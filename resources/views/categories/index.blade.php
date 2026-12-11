@extends('layouts.app')

@section('title', 'Kategori')
@section('subtitle', 'Kelola kelompok barang inventaris')

@section('content')
    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Kategori']]" />

    <div class="card app-card">
        <div class="card-header app-card-header">
            <div class="me-auto">
                <h2 class="card-title">Daftar Kategori</h2>
                <p class="card-subtitle">Kategori yang masih memiliki barang tidak dapat dihapus.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
            </button>
        </div>

        <x-table-toolbar :search="$search" :sort="$sort" :direction="$direction" placeholder="Cari nama kategori...">
            <select name="filter" class="form-select form-select-sm" aria-label="Filter kategori" data-auto-submit>
                <option value="">Semua Kategori</option>
                <option value="with_items" @selected($filter === 'with_items')>Memiliki Barang</option>
                <option value="empty" @selected($filter === 'empty')>Belum Ada Barang</option>
            </select>
        </x-table-toolbar>

        <div class="table-responsive">
            <table class="table app-table">
                <thead>
                    <tr>
                        <x-sortable-th column="id" label="#" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="name" label="Nama Kategori" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="items_count" label="Jumlah Barang" :sort="$sort" :direction="$direction" />
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="cell-muted">{{ \App\Support\Formatters::number($categories->firstItem() + $loop->index) }}</td>
                            <td class="cell-strong">{{ $category->name }}</td>
                            <td>
                                @if ($category->items_count > 0)
                                    <span class="badge badge-soft-info">
                                        <i class="bi bi-box-seam"></i>
                                        {{ \App\Support\Formatters::number($category->items_count) }} barang
                                    </span>
                                @else
                                    <span class="badge badge-soft-secondary">
                                        <i class="bi bi-inbox"></i> Belum ada barang
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="cell-actions justify-content-end">
                                    <button type="button"
                                            class="btn btn-icon btn-edit"
                                            title="Ubah kategori"
                                            data-bs-toggle="tooltip"
                                            data-edit-category
                                            data-action="{{ route('categories.update', $category) }}"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button"
                                            class="btn btn-icon btn-delete"
                                            title="Hapus kategori"
                                            data-bs-toggle="tooltip"
                                            data-confirm-action="{{ route('categories.destroy', $category) }}"
                                            data-confirm-method="DELETE"
                                            data-confirm-title="Hapus Kategori?"
                                            data-confirm-message="Kategori {{ $category->name }} akan dihapus. Penghapusan ditolak jika masih ada barang di kategori ini."
                                            data-confirm-button="Ya, Hapus"
                                            data-confirm-variant="danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="cell-empty">
                                <i class="bi bi-inbox"></i>
                                <strong>Tidak ada data</strong>
                                <span>Belum ada kategori yang sesuai dengan pencarian atau filter.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-table-footer :paginator="$categories" />
    </div>

    <div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('categories.store') }}" class="modal-content app-modal" data-submit-loading>
                @csrf
                <input type="hidden" name="_form" value="create">

                <div class="modal-header">
                    <h5 class="modal-title" id="createCategoryModalTitle"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="create_category_name" class="form-label">Nama Kategori <span class="required-star">*</span></label>
                    <input type="text" name="name" id="create_category_name" value="{{ old('_form') === 'create' ? old('name') : '' }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="cth: Alat Lab" data-autofocus required>
                    <x-form-error name="name" />
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST"
                  action="{{ old('_form') === 'edit' && old('_edit_id') ? route('categories.update', old('_edit_id')) : '#' }}"
                  class="modal-content app-modal"
                  id="editCategoryForm"
                  data-submit-loading>
                @csrf
                @method('PUT')
                <input type="hidden" name="_form" value="edit">
                <input type="hidden" name="_edit_id" id="edit_category_id" value="{{ old('_edit_id') }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="editCategoryModalTitle"><i class="bi bi-pencil-square me-2"></i>Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="edit_category_name" class="form-label">Nama Kategori <span class="required-star">*</span></label>
                    <input type="text" name="name" id="edit_category_name" value="{{ old('_form') === 'edit' ? old('name') : '' }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="cth: Alat Lab" data-autofocus required>
                    <x-form-error name="name" />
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
            const editForm = document.getElementById('editCategoryForm');

            document.querySelectorAll('[data-edit-category]').forEach(function (button) {
                button.addEventListener('click', function () {
                    editForm.action = button.dataset.action;
                    document.getElementById('edit_category_id').value = button.dataset.id;
                    document.getElementById('edit_category_name').value = button.dataset.name;
                    window.openModal('editCategoryModal');
                });
            });

            @if (old('_form') === 'create')
                window.openModal('createCategoryModal');
            @elseif (old('_form') === 'edit')
                window.openModal('editCategoryModal');
            @endif
        });
    </script>
@endpush
