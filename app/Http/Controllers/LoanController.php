<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesTables;
use App\Http\Requests\LoanRequest;
use App\Http\Requests\UserLoanRequest;
use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoanController extends Controller
{
    use PaginatesTables;

    public function index(Request $request): View
    {
        Loan::syncOverdueStatuses();

        $user = $request->user();
        $search = trim((string) $request->input('q'));
        $statusFilter = $request->input('status');
        $sort = in_array($request->input('sort'), ['id', 'user', 'item', 'quantity', 'loan_date', 'due_date', 'status'], true)
            ? $request->input('sort')
            : 'loan_date';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';
        if (! $request->filled('direction') && $sort === 'loan_date') {
            $direction = 'desc';
        }

        $query = Loan::query()->with(['user', 'item']);

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if (in_array($statusFilter, ['dipinjam', 'dikembalikan', 'terlambat'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%');
                })->orWhereHas('item', function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('code', 'like', '%'.$search.'%');
                });

                if (ctype_digit($search)) {
                    $query->orWhere('loans.id', (int) $search);
                }
            });
        }

        $sortColumns = [
            'id' => 'loans.id',
            'user' => User::withTrashed()->select('name')->whereColumn('users.id', 'loans.user_id'),
            'item' => Item::withTrashed()->select('name')->whereColumn('items.id', 'loans.item_id'),
            'quantity' => 'loans.quantity',
            'loan_date' => 'loans.loan_date',
            'due_date' => 'loans.due_date',
            'status' => 'loans.status',
        ];

        $query->orderBy($sortColumns[$sort], $direction);
        if ($sort !== 'id') {
            $query->orderByDesc('loans.id');
        }

        $loans = $this->paginateTable($query, $request);

        $users = $user->isAdmin()
            ? User::query()->select('id', 'name', 'role')->orderBy('name')->get()
            : collect();

        $availableItems = $user->isAdmin()
            ? Item::query()->select('id', 'name', 'stock')->where('stock', '>', 0)->orderBy('name')->get()
            : collect();

        $returnLoan = old('_return_loan_id')
            ? Loan::query()->with(['user', 'item'])->find(old('_return_loan_id'))
            : null;

        return view('loans.index', compact(
            'loans',
            'users',
            'availableItems',
            'returnLoan',
            'search',
            'statusFilter',
            'sort',
            'direction',
        ));
    }

    public function store(LoanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->createLoan(
            userId: $validated['user_id'],
            itemId: $validated['item_id'],
            quantity: $validated['quantity'],
            loanDate: $validated['loan_date'],
            dueDate: $validated['due_date'],
            adminCreated: true,
        );

        return back()->with('success', 'Peminjaman berhasil ditambahkan dan stok barang telah diperbarui.');
    }

    public function storeByUser(UserLoanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $this->createLoan(
            userId: $request->user()->id,
            itemId: $validated['item_id'],
            quantity: $validated['quantity'],
            loanDate: $validated['loan_date'],
            dueDate: $validated['due_date'],
            adminCreated: false,
        );

        return back()->with('success', 'Peminjaman berhasil diajukan. Silakan cek menu Peminjaman.');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        $loan->loadMissing(['user', 'item']);
        $description = 'Menghapus peminjaman '.$loan->item->name.' oleh '.$loan->user->name;

        DB::transaction(function () use ($loan) {
            if ($loan->status !== 'dikembalikan') {
                $item = Item::withTrashed()->lockForUpdate()->find($loan->item_id);

                if ($item) {
                    $item->increment('stock', $loan->quantity);
                }
            }

            if ($loan->returnLog) {
                $loan->returnLog->delete();
            }

            $loan->delete();
        });

        ActivityLog::record('delete_loan', $description);

        return back()->with('success', 'Peminjaman berhasil dihapus.');
    }

    private function createLoan(
        int $userId,
        int $itemId,
        int $quantity,
        string $loanDate,
        string $dueDate,
        bool $adminCreated,
    ): Loan {
        return DB::transaction(function () use ($userId, $itemId, $quantity, $loanDate, $dueDate, $adminCreated) {
            $item = Item::query()->lockForUpdate()->findOrFail($itemId);
            $user = User::query()->findOrFail($userId);

            if ($item->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah pinjam melebihi stok tersedia ('.$item->stock.').',
                ]);
            }

            $loan = Loan::create([
                'user_id' => $userId,
                'item_id' => $itemId,
                'quantity' => $quantity,
                'loan_date' => $loanDate,
                'due_date' => $dueDate,
                'status' => 'dipinjam',
            ]);

            $item->decrement('stock', $quantity);

            $description = $adminCreated
                ? 'Menambahkan peminjaman '.$item->name.' untuk '.$user->name
                : 'Mengajukan peminjaman '.$item->name;

            ActivityLog::record('create_loan', $description);

            return $loan;
        });
    }
}
