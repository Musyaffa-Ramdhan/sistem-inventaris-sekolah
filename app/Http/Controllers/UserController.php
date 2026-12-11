<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesTables;
use App\Http\Requests\UserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    use PaginatesTables;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));
        $roleFilter = $request->input('role');
        $sort = in_array($request->input('sort'), ['name', 'email', 'role', 'created_at'], true)
            ? $request->input('sort')
            : 'name';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $query = User::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if (in_array($roleFilter, ['admin', 'user'], true)) {
            $query->where('role', $roleFilter);
        }

        $users = $this->paginateTable($query->orderBy($sort, $direction), $request);

        return view('users.index', compact('users', 'search', 'roleFilter', 'sort', 'direction'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        ActivityLog::record('create_user', 'Menambahkan pengguna '.$user->name.' ('.$user->roleLabel().')');

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        if ($user->role === 'admin'
            && $validated['role'] !== 'admin'
            && User::query()->where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun Admin.');
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        ActivityLog::record('update_user', 'Mengubah pengguna '.$user->name.' ('.$user->roleLabel().')');

        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Akun Admin tidak dapat dihapus.');
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::record('delete_user', 'Menghapus pengguna '.$name);

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
