@extends('layouts.app')

@section('title', 'Manajemen User')
@section('subtitle', 'Kelola akun pengguna sistem inventaris')

@section('content')
    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Manajemen User']]" />

    <div class="card app-card">
        <div class="card-header app-card-header">
            <div class="me-auto">
                <h2 class="card-title">Daftar Pengguna</h2>
                <p class="card-subtitle">Akun Admin tidak dapat dihapus untuk menjaga keamanan sistem.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
            </button>
        </div>

        <x-table-toolbar :search="$search" :sort="$sort" :direction="$direction" placeholder="Cari nama atau email...">
            <select name="role" class="form-select form-select-sm" aria-label="Filter role" data-auto-submit>
                <option value="">Semua Peran</option>
                <option value="admin" @selected($roleFilter === 'admin')>Admin</option>
                <option value="user" @selected($roleFilter === 'user')>User</option>
            </select>
        </x-table-toolbar>

        <div class="table-responsive">
            <table class="table app-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <x-sortable-th column="name" label="Nama" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="email" label="Email" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="role" label="Peran" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="created_at" label="Terdaftar" :sort="$sort" :direction="$direction" />
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="cell-muted">{{ \App\Support\Formatters::number($users->firstItem() + $loop->index) }}</td>
                            <td class="cell-strong">
                                {{ $user->name }}
                                @if ($user->id === auth()->id())
                                    <span class="badge badge-soft-info ms-1">Anda</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td><x-role-badge :role="$user->role" /></td>
                            <td class="cell-muted">{{ \App\Support\Formatters::date($user->created_at) }}</td>
                            <td>
                                <div class="cell-actions justify-content-end">
                                    <button type="button"
                                            class="btn btn-icon btn-edit"
                                            title="Ubah pengguna"
                                            data-bs-toggle="tooltip"
                                            data-edit-user
                                            data-action="{{ route('users.update', $user) }}"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-role="{{ $user->role }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    @if ($user->role !== 'admin')
                                        <button type="button"
                                                class="btn btn-icon btn-delete"
                                                title="Hapus pengguna"
                                                data-bs-toggle="tooltip"
                                                data-confirm-action="{{ route('users.destroy', $user) }}"
                                                data-confirm-method="DELETE"
                                                data-confirm-title="Hapus Pengguna?"
                                                data-confirm-message="Akun {{ $user->name }} akan dihapus. Riwayat peminjaman dan activity log tetap tersimpan."
                                                data-confirm-button="Ya, Hapus"
                                                data-confirm-variant="danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="cell-empty">
                                <i class="bi bi-inbox"></i>
                                <strong>Tidak ada data</strong>
                                <span>Belum ada pengguna yang sesuai dengan pencarian atau filter.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-table-footer :paginator="$users" />
    </div>

    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="POST" action="{{ route('users.store') }}" class="modal-content app-modal" data-submit-loading>
                @csrf
                <input type="hidden" name="_form" value="create_user">

                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalTitle"><i class="bi bi-person-plus me-2"></i>Tambah Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="create_user_name" class="form-label">Nama <span class="required-star">*</span></label>
                            <input type="text" name="name" id="create_user_name"
                                   value="{{ old('_form') === 'create_user' ? old('name') : '' }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="cth: Maya Putri" data-autofocus required>
                            <x-form-error name="name" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="create_user_email" class="form-label">Email <span class="required-star">*</span></label>
                            <input type="email" name="email" id="create_user_email"
                                   value="{{ old('_form') === 'create_user' ? old('email') : '' }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="email@sekolah.test" required>
                            <x-form-error name="email" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="create_user_role" class="form-label">Peran <span class="required-star">*</span></label>
                            <select name="role" id="create_user_role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="user" @selected(old('_form') === 'create_user' && old('role', 'user') === 'user')>User</option>
                                <option value="admin" @selected(old('_form') === 'create_user' && old('role') === 'admin')>Admin</option>
                            </select>
                            <x-form-error name="role" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="create_user_password" class="form-label">Kata Sandi <span class="required-star">*</span></label>
                            <input type="password" name="password" id="create_user_password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                            <x-form-error name="password" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="create_user_password_confirmation" class="form-label">Konfirmasi Kata Sandi <span class="required-star">*</span></label>
                            <input type="password" name="password_confirmation" id="create_user_password_confirmation"
                                   class="form-control" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="POST"
                  action="{{ old('_form') === 'edit_user' && old('_edit_id') ? route('users.update', old('_edit_id')) : '#' }}"
                  class="modal-content app-modal"
                  id="editUserForm"
                  data-submit-loading>
                @csrf
                @method('PUT')
                <input type="hidden" name="_form" value="edit_user">
                <input type="hidden" name="_edit_id" id="edit_user_id" value="{{ old('_edit_id') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalTitle"><i class="bi bi-pencil-square me-2"></i>Edit Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_user_name" class="form-label">Nama <span class="required-star">*</span></label>
                            <input type="text" name="name" id="edit_user_name"
                                   value="{{ old('_form') === 'edit_user' ? old('name') : '' }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="cth: Maya Putri" data-autofocus required>
                            <x-form-error name="name" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_user_email" class="form-label">Email <span class="required-star">*</span></label>
                            <input type="email" name="email" id="edit_user_email"
                                   value="{{ old('_form') === 'edit_user' ? old('email') : '' }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="email@sekolah.test" required>
                            <x-form-error name="email" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_user_role" class="form-label">Peran <span class="required-star">*</span></label>
                            <select name="role" id="edit_user_role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="user" @selected(old('_form') === 'edit_user' && old('role', 'user') === 'user')>User</option>
                                <option value="admin" @selected(old('_form') === 'edit_user' && old('role') === 'admin')>Admin</option>
                            </select>
                            <x-form-error name="role" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_user_password" class="form-label">Kata Sandi Baru</label>
                            <input type="password" name="password" id="edit_user_password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                            <x-form-error name="password" />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_user_password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" id="edit_user_password_confirmation"
                                   class="form-control" placeholder="Ulangi kata sandi baru" autocomplete="new-password">
                        </div>
                        <div class="col-12">
                            <div class="form-text">
                                Biarkan kolom kata sandi kosong jika tidak ingin mengubah kata sandi pengguna ini.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editForm = document.getElementById('editUserForm');

            document.querySelectorAll('[data-edit-user]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (!editForm) {
                        return;
                    }

                    editForm.action = button.dataset.action;
                    document.getElementById('edit_user_id').value = button.dataset.id;
                    document.getElementById('edit_user_name').value = button.dataset.name;
                    document.getElementById('edit_user_email').value = button.dataset.email;
                    document.getElementById('edit_user_role').value = button.dataset.role;
                    document.getElementById('edit_user_password').value = '';
                    document.getElementById('edit_user_password_confirmation').value = '';

                    window.openModal('editUserModal');
                });
            });

            @if (old('_form') === 'create_user')
                window.openModal('createUserModal');
            @elseif (old('_form') === 'edit_user')
                window.openModal('editUserModal');
            @endif
        });
    </script>
@endpush
