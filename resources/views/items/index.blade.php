@extends('layouts.app')

@section('title', 'Barang')
@section('subtitle', 'Kelola data barang inventaris sekolah')

@section('content')
    @php
    $isAdmin = auth()->user()->isAdmin();
@endphp

    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Barang']]" />

    <div class="card app-card">
        <div class="card-header app-card-header">
            <div class="me-auto">
                <h2 class="card-title">Daftar Barang Inventaris</h2>
                <p class="card-subtitle">
                    @if ($isAdmin)
                        Tambah, ubah, dan hapus data barang beserta stoknya.
                    @else
                        Lihat ketersediaan barang lalu ajukan peminjaman.
                    @endif
                </p>
            </div>
            @if ($isAdmin)
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createItemModal">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                </button>
            @endif
        </div>

        <x-table-toolbar :search="$search" :sort="$sort" :direction="$direction" placeholder="Cari nama, kode, atau kategori...">
            <select name="category" class="form-select form-select-sm" aria-label="Filter kategori" data-auto-submit>
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryFilter === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <select name="condition" class="form-select form-select-sm" aria-label="Filter kondisi" data-auto-submit>
                <option value="">Semua Kondisi</option>
                <option value="baik" @selected($conditionFilter === 'baik')>Baik</option>
                <option value="rusak ringan" @selected($conditionFilter === 'rusak ringan')>Rusak Ringan</option>
                <option value="rusak berat" @selected($conditionFilter === 'rusak berat')>Rusak Berat</option>
            </select>
        </x-table-toolbar>

        <div class="table-responsive">
            <table class="table app-table">
                <thead>
                    <tr>
                        <x-sortable-th column="id" label="#" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="code" label="Kode" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="name" label="Nama Barang" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="category" label="Kategori" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="stock" label="Stok" align="end" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="condition" label="Kondisi" :sort="$sort" :direction="$direction" />
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td class="cell-muted">{{ \App\Support\Formatters::number($items->firstItem() + $loop->index) }}</td>
                            <td><span class="cell-code">{{ $item->code }}</span></td>
                            <td>
                                <span class="cell-strong">{{ $item->name }}</span>
                                @if ($item->stock === 0)
                                    <span class="badge badge-soft-secondary ms-1">Stok habis</span>
                                @endif
                            </td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td class="text-end fw-bold">{{ \App\Support\Formatters::number($item->stock) }}</td>
                            <td><x-status-badge :status="$item->condition" /></td>
                            <td>
                                @if ($isAdmin)
                                    <div class="cell-actions justify-content-end">
                                        <button type="button"
                                                class="btn btn-icon btn-edit"
                                                title="Ubah barang"
                                                data-bs-toggle="tooltip"
                                                data-edit-item
                                                data-action="{{ route('items.update', $item) }}"
                                                data-id="{{ $item->id }}"
                                                data-category="{{ $item->category_id }}"
                                                data-name="{{ $item->name }}"
                                                data-code="{{ $item->code }}"
                                                data-stock="{{ $item->stock }}"
                                                data-condition="{{ $item->condition }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button"
                                                class="btn btn-icon btn-delete"
                                                title="Hapus barang"
                                                data-bs-toggle="tooltip"
                                                data-confirm-action="{{ route('items.destroy', $item) }}"
                                                data-confirm-method="DELETE"
                                                data-confirm-title="Hapus Barang?"
                                                data-confirm-message="Barang {{ $item->name }} akan dihapus dari daftar. Riwayat peminjaman tetap tersimpan."
                                                data-confirm-button="Ya, Hapus"
                                                data-confirm-variant="danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                @else
                                    <div class="d-flex justify-content-end">
                                        @if ($item->stock > 0)
                                            <button type="button"
                                                    class="btn btn-sm btn-borrow"
                                                    data-loan-button
                                                    data-action="{{ route('items.loans.store', $item) }}"
                                                    data-item-id="{{ $item->id }}"
                                                    data-item-name="{{ $item->name }}"
                                                    data-item-stock="{{ $item->stock }}">
                                                <i class="bi bi-arrow-left-right me-1"></i> Pinjam
                                            </button>
                                        @else
                                            <span class="badge badge-soft-secondary">Stok habis</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="cell-empty">
                                <i class="bi bi-inbox"></i>
                                <strong>Tidak ada data</strong>
                                <span>Belum ada barang yang sesuai dengan pencarian atau filter.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-table-footer :paginator="$items" />
    </div>

    @if ($isAdmin)
        <div class="modal fade" id="createItemModal" tabindex="-1" aria-labelledby="createItemModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <form method="POST" action="{{ route('items.store') }}" class="modal-content app-modal" data-submit-loading>
                    @csrf
                    <input type="hidden" name="_form" value="create">

                    <div class="modal-header">
                        <h5 class="modal-title" id="createItemModalTitle"><i class="bi bi-plus-circle me-2"></i>Tambah Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="create_category_id" class="form-label">Kategori <span class="required-star">*</span></label>
                                <select name="category_id" id="create_category_id" class="form-select @error('category_id') is-invalid @enderror" data-autofocus required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('category_id', $categories->first()?->id) === (string) $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-form-error name="category_id" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="create_name" class="form-label">Nama Barang <span class="required-star">*</span></label>
                                <input type="text" name="name" id="create_name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="cth: Mikroskop" required>
                                <x-form-error name="name" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="create_code" class="form-label">Kode/SKU <span class="required-star">*</span></label>
                                <input type="text" name="code" id="create_code" value="{{ old('code') }}"
                                       class="form-control @error('code') is-invalid @enderror"
                                       placeholder="cth: LAB-001" required>
                                <x-form-error name="code" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="create_stock" class="form-label">Stok <span class="required-star">*</span></label>
                                <input type="number" name="stock" id="create_stock" value="{{ old('stock', 0) }}" min="0" step="1"
                                       class="form-control @error('stock') is-invalid @enderror"
                                       placeholder="cth: 10" required>
                                <x-form-error name="stock" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="create_condition" class="form-label">Kondisi <span class="required-star">*</span></label>
                                <select name="condition" id="create_condition" class="form-select @error('condition') is-invalid @enderror" required>
                                    <option value="baik" @selected(old('condition', 'baik') === 'baik')>Baik</option>
                                    <option value="rusak ringan" @selected(old('condition') === 'rusak ringan')>Rusak Ringan</option>
                                    <option value="rusak berat" @selected(old('condition') === 'rusak berat')>Rusak Berat</option>
                                </select>
                                <x-form-error name="condition" />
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

        <div class="modal fade" id="editItemModal" tabindex="-1" aria-labelledby="editItemModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <form method="POST"
                      action="{{ old('_form') === 'edit' && old('_edit_id') ? route('items.update', old('_edit_id')) : '#' }}"
                      class="modal-content app-modal"
                      id="editItemForm"
                      data-submit-loading>
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="edit">
                    <input type="hidden" name="_edit_id" id="edit_item_id" value="{{ old('_edit_id') }}">

                    <div class="modal-header">
                        <h5 class="modal-title" id="editItemModalTitle"><i class="bi bi-pencil-square me-2"></i>Edit Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="edit_category_id" class="form-label">Kategori <span class="required-star">*</span></label>
                                <select name="category_id" id="edit_category_id" class="form-select @error('category_id') is-invalid @enderror" data-autofocus required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-form-error name="category_id" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="edit_name" class="form-label">Nama Barang <span class="required-star">*</span></label>
                                <input type="text" name="name" id="edit_name" value="{{ old('_form') === 'edit' ? old('name') : '' }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="cth: Mikroskop" required>
                                <x-form-error name="name" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="edit_code" class="form-label">Kode/SKU <span class="required-star">*</span></label>
                                <input type="text" name="code" id="edit_code" value="{{ old('_form') === 'edit' ? old('code') : '' }}"
                                       class="form-control @error('code') is-invalid @enderror"
                                       placeholder="cth: LAB-001" required>
                                <x-form-error name="code" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="edit_stock" class="form-label">Stok <span class="required-star">*</span></label>
                                <input type="number" name="stock" id="edit_stock" value="{{ old('_form') === 'edit' ? old('stock') : '' }}" min="0" step="1"
                                       class="form-control @error('stock') is-invalid @enderror"
                                       placeholder="cth: 10" required>
                                <x-form-error name="stock" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="edit_condition" class="form-label">Kondisi <span class="required-star">*</span></label>
                                <select name="condition" id="edit_condition" class="form-select @error('condition') is-invalid @enderror" required>
                                    <option value="baik" @selected(old('_form') === 'edit' && old('condition') === 'baik')>Baik</option>
                                    <option value="rusak ringan" @selected(old('_form') === 'edit' && old('condition') === 'rusak ringan')>Rusak Ringan</option>
                                    <option value="rusak berat" @selected(old('_form') === 'edit' && old('condition') === 'rusak berat')>Rusak Berat</option>
                                </select>
                                <x-form-error name="condition" />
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
    @endif

    @unless ($isAdmin)
        <div class="modal fade" id="loanItemModal" tabindex="-1" aria-labelledby="loanItemModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST"
                      action="{{ old('item_id') ? route('items.loans.store', old('item_id')) : '#' }}"
                      class="modal-content app-modal"
                      id="loanItemForm"
                      data-submit-loading>
                    @csrf
                    <input type="hidden" name="_form" value="loan">
                    <input type="hidden" name="item_id" id="loan_item_id" value="{{ old('item_id') }}">

                    <div class="modal-header">
                        <h5 class="modal-title" id="loanItemModalTitle"><i class="bi bi-arrow-left-right me-2"></i>Pinjam Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="demo-hint mb-3">
                            <strong id="loanItemName">{{ $oldLoanItem?->name ?? 'Barang dipilih' }}</strong><br>
                            Stok tersedia: <strong id="loanItemStock">{{ $oldLoanItem?->stock ?? '-' }}</strong> unit
                        </div>

                        <div class="mb-3">
                            <label for="loan_quantity" class="form-label">Jumlah Pinjam <span class="required-star">*</span></label>
                            <input type="number" name="quantity" id="loan_quantity" value="{{ old('quantity', 1) }}" min="1" step="1"
                                   max="{{ $oldLoanItem?->stock }}"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   placeholder="cth: 1" data-autofocus required>
                            <x-form-error name="quantity" />
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="loan_date" class="form-label">Tanggal Pinjam <span class="required-star">*</span></label>
                                <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', now()->toDateString()) }}"
                                       class="form-control @error('loan_date') is-invalid @enderror" placeholder="Pilih tanggal" required>
                                <x-form-error name="loan_date" />
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="due_date" class="form-label">Jatuh Tempo <span class="required-star">*</span></label>
                                <input type="date" name="due_date" id="due_date" value="{{ old('due_date', now()->addDays(7)->toDateString()) }}"
                                       class="form-control @error('due_date') is-invalid @enderror" placeholder="Pilih tanggal" required>
                                <x-form-error name="due_date" />
                            </div>
                        </div>

                        <div class="form-text mt-3">
                            Peminjaman langsung tercatat dengan status <strong>dipinjam</strong> dan stok berkurang otomatis.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Ajukan Pinjam</button>
                    </div>
                </form>
            </div>
        </div>
    @endunless
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editForm = document.getElementById('editItemForm');

            document.querySelectorAll('[data-edit-item]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (!editForm) {
                        return;
                    }

                    editForm.action = button.dataset.action;
                    document.getElementById('edit_item_id').value = button.dataset.id;
                    document.getElementById('edit_category_id').value = button.dataset.category;
                    document.getElementById('edit_name').value = button.dataset.name;
                    document.getElementById('edit_code').value = button.dataset.code;
                    document.getElementById('edit_stock').value = button.dataset.stock;
                    document.getElementById('edit_condition').value = button.dataset.condition;

                    window.openModal('editItemModal');
                });
            });

            const loanForm = document.getElementById('loanItemForm');

            document.querySelectorAll('[data-loan-button]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (!loanForm) {
                        return;
                    }

                    loanForm.action = button.dataset.action;
                    document.getElementById('loan_item_id').value = button.dataset.itemId;
                    document.getElementById('loanItemName').textContent = button.dataset.itemName;
                    document.getElementById('loanItemStock').textContent = button.dataset.itemStock;
                    document.getElementById('loan_quantity').max = button.dataset.itemStock;
                    document.getElementById('loan_quantity').value = 1;

                    window.openModal('loanItemModal');
                });
            });

            @if (old('_form') === 'create')
                window.openModal('createItemModal');
            @elseif (old('_form') === 'edit')
                window.openModal('editItemModal');
            @elseif (old('_form') === 'loan')
                window.openModal('loanItemModal');
            @endif
        });
    </script>
@endpush
