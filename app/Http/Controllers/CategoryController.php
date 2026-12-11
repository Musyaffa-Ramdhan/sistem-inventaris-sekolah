<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesTables;
use App\Http\Requests\CategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use PaginatesTables;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));
        $filter = $request->input('filter');
        $sort = in_array($request->input('sort'), ['id', 'name', 'items_count', 'created_at'], true)
            ? $request->input('sort')
            : 'name';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $query = Category::query()->withCount('items');

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if ($filter === 'with_items') {
            $query->has('items');
        } elseif ($filter === 'empty') {
            $query->doesntHave('items');
        }

        $categories = $this->paginateTable(
            $query->orderBy($sort, $direction),
            $request
        );

        return view('categories.index', compact('categories', 'search', 'filter', 'sort', 'direction'));
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        ActivityLog::record('create_category', 'Menambahkan kategori '.$category->name);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        ActivityLog::record('update_category', 'Mengubah kategori '.$category->name);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Tidak bisa dihapus, masih ada barang di kategori ini.');
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::record('delete_category', 'Menghapus kategori '.$name);

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
