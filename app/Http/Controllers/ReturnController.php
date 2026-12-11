<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesTables;
use App\Http\Requests\ReturnRequest;
use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Loan;
use App\Models\ReturnLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReturnController extends Controller
{
    use PaginatesTables;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));
        $conditionFilter = $request->input('condition');
        $sort = in_array($request->input('sort'), ['id', 'user', 'item', 'returned_at', 'condition', 'notes'], true)
            ? $request->input('sort')
            : 'returned_at';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';
        if (! $request->filled('direction') && $sort === 'returned_at') {
            $direction = 'desc';
        }

        $query = ReturnLog::query()
            ->select('return_logs.*')
            ->with(['loan.user', 'loan.item'])
            ->whereHas('loan', function ($loanQuery) {
                $loanQuery->whereNull('loans.deleted_at');
            });

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('return_logs.notes', 'like', '%'.$search.'%')
                    ->orWhereHas('loan.user', function ($userQuery) use ($search) {
                        $userQuery->where('users.name', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('loan.item', function ($itemQuery) use ($search) {
                        $itemQuery->where('items.name', 'like', '%'.$search.'%')
                            ->orWhere('items.code', 'like', '%'.$search.'%');
                    });
            });
        }

        if (in_array($conditionFilter, ['baik', 'rusak ringan', 'rusak berat'], true)) {
            $query->where('return_logs.condition_on_return', $conditionFilter);
        }

        $userNameSubquery = User::withTrashed()
            ->select('users.name')
            ->whereIn('users.id', Loan::query()
                ->select('user_id')
                ->whereColumn('loans.id', 'return_logs.loan_id'));

        $itemNameSubquery = Item::withTrashed()
            ->select('items.name')
            ->whereIn('items.id', Loan::query()
                ->select('item_id')
                ->whereColumn('loans.id', 'return_logs.loan_id'));

        $sortColumns = [
            'id' => 'return_logs.id',
            'user' => $userNameSubquery,
            'item' => $itemNameSubquery,
            'returned_at' => 'return_logs.returned_at',
            'condition' => 'return_logs.condition_on_return',
            'notes' => 'return_logs.notes',
        ];

        $query->orderBy($sortColumns[$sort], $direction);
        if ($sort !== 'id') {
            $query->orderByDesc('return_logs.id');
        }

        $returns = $this->paginateTable($query, $request);

        return view('returns.index', compact('returns', 'search', 'conditionFilter', 'sort', 'direction'));
    }

    public function store(ReturnRequest $request, Loan $loan): RedirectResponse
    {
        if (! $loan->isActive()) {
            return back()->with('error', 'Peminjaman ini sudah dikembalikan atau tidak aktif.');
        }

        if ($loan->returnLog()->exists()) {
            return back()->with('error', 'Peminjaman ini sudah memiliki catatan pengembalian.');
        }

        $validated = $request->validated();

        if ($validated['returned_at'] < $loan->loan_date->format('Y-m-d')) {
            return back()
                ->withErrors(['returned_at' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.'])
                ->withInput();
        }

        $loan->loadMissing(['user', 'item']);

        DB::transaction(function () use ($loan, $validated) {
            $item = Item::withTrashed()->lockForUpdate()->findOrFail($loan->item_id);

            $loan->update(['status' => 'dikembalikan']);

            $loan->returnLog()->create([
                'returned_at' => $validated['returned_at'],
                'condition_on_return' => $validated['condition_on_return'],
                'notes' => $validated['notes'] ?: null,
            ]);

            $item->increment('stock', $loan->quantity);

            if ($validated['condition_on_return'] !== 'baik') {
                $item->update(['condition' => $validated['condition_on_return']]);
            }

            ActivityLog::record(
                'return_item',
                'Mengembalikan '.$item->name.' oleh '.$loan->user->name
            );
        });

        return back()->with('success', 'Barang berhasil dikembalikan dan stok telah diperbarui.');
    }
}
