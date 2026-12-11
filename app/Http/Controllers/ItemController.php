<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesTables;
use App\Http\Requests\ItemRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    use PaginatesTables;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));
        $categoryFilter = $request->input('category');
        $conditionFilter = $request->input('condition');
        $sort = in_array($request->input('sort'), ['id', 'name', 'code', 'category', 'stock', 'condition', 'created_at'], true)
            ? $request->input('sort')
            : 'name';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $query = Item::query()->with('category');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('code', 'like', '%'.$search.'%')
                    ->orWhereHas('category', function ($query) use ($search) {
                        $query->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($categoryFilter) {
            $query->where('category_id', $categoryFilter);
        }

        if (in_array($conditionFilter, ['baik', 'rusak ringan', 'rusak berat'], true)) {
            $query->where('condition', $conditionFilter);
        }

        if ($sort === 'category') {
            $query->orderBy(
                Category::withTrashed()
                    ->select('categories.name')
                    ->whereColumn('categories.id', 'items.category_id'),
                $direction
            )->orderBy('items.id');
        } else {
            $query->orderBy('items.'.$sort, $direction)->orderBy('items.id');
        }

        $items = $this->paginateTable($query, $request);
        $categories = Category::query()->select('id', 'name')->orderBy('name')->get();
        $oldLoanItem = old('item_id') ? Item::query()->find(old('item_id')) : null;

        return view('items.index', compact(
            'items',
            'categories',
            'oldLoanItem',
            'search',
            'categoryFilter',
            'conditionFilter',
            'sort',
            'direction',
        ));
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        $item = Item::create($request->validated());

        ActivityLog::record('create_item', 'Menambahkan barang '.$item->name);

        return back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        ActivityLog::record('update_item', 'Mengubah barang '.$item->name);

        return back()->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->hasActiveLoans()) {
            return back()->with('error', 'Tidak bisa dihapus, barang masih dipinjam.');
        }

        $name = $item->name;
        $item->delete();

        ActivityLog::record('delete_item', 'Menghapus barang '.$name);

        return back()->with('success', 'Barang berhasil dihapus.');
    }
}
