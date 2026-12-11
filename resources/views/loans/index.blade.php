@extends('layouts.app')

@section('title', 'Peminjaman')
@section('subtitle', 'Pantau transaksi peminjaman barang')

@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $activeStatus = $statusFilter ?: 'all';
    @endphp

    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Peminjaman']]" />

    <div class="card app-card">
        <div class="card-header app-card-header">
            <div class="me-auto">
                <h2 class="card-title">Daftar Peminjaman</h2>
                <p class="card-subtitle">
                    @if ($isAdmin)
                        Semua transaksi peminjaman sekolah. Status terlambat diperbarui otomatis dari jatuh tempo.
                    @else
                        Hanya menampilkan peminjaman milik Anda.
                    @endif
                </p>
            </div>
            @if ($isAdmin)
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createLoanModal">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman
                </button>
            @endif
        </div>

        <x-table-toolbar :search="$search" :sort="$sort" :direction="$direction" placeholder="Cari peminjam, barang, atau kode..." />

        <div class="status-tabs">
            @foreach (['all' => 'Semua', 'dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'terlambat' => 'Terlambat'] as $value => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $value, 'page' => 1]) }}"
                   class="status-tab {{ $activeStatus === $value ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="table app-table">
                <thead>
                    <tr>
                        <x-sortable-th column="id" label="#" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="user" label="Peminjam" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="item" label="Barang" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="quantity" label="Jumlah" align="end" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="loan_date" label="Tgl Pinjam" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="due_date" label="Jatuh Tempo" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="status" label="Status" :sort="$sort" :direction="$direction" />
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="cell-muted">{{ \App\Support\Formatters::number($loans->firstItem() + $loop->index) }}</td>
                            <td>
                                @if ($isAdmin)
                                    <span class="cell-strong">{{ $loan->user?->name ?? 'Pengguna dihapus' }}</span>
                                @else
                                    <span class="cell-muted">- (saya)</span>
                                @endif
                            </td>
                            <td>
                                <span class="cell-strong">{{ $loan->item?->name ?? 'Barang dihapus' }}</span>
                                <span class="cell-code ms-1">{{ $loan->item?->code ?? '-' }}</span>
                            </td>
                            <td class="text-end fw-bold">{{ \App\Support\Formatters::number($loan->quantity) }}</td>
                            <td>{{ \App\Support\Formatters::date($loan->loan_date) }}</td>
                            <td>{{ \App\Support\Formatters::date($loan->due_date) }}</td>
                            <td><x-status-badge :status="$loan->status" /></td>
                            <td>
                                @if ($isAdmin)
                                    <div class="cell-actions justify-content-end">
                                        @if ($loan->isActive())
                                            <button type="button"
                                                    class="btn btn-sm btn-return"
                                                    title="Kembalikan barang"
                                                    data-return-button
                                                    data-action="{{ route('loans.return.store', $loan) }}"
                                                    data-id="{{ $loan->id }}"
                                                    data-item="{{ $loan->item?->name ?? 'Barang dihapus' }}"
                                                    data-user="{{ $loan->user?->name ?? 'Pengguna dihapus' }}"
                                                    data-quantity="{{ $loan->quantity }}"
                                                    data-loan-date="{{ $loan->loan_date->format('Y-m-d') }}">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Kembalikan
                                            </button>
                                        @endif
                                        <button type="button"
                                                class="btn btn-icon btn-delete"
                                                title="Hapus peminjaman"
                                                data-bs-toggle="tooltip"
                                                data-confirm-action="{{ route('loans.destroy', $loan) }}"
                                                data-confirm-method="DELETE"
                                                data-confirm-title="Hapus Peminjaman?"
                                                data-confirm-message="Peminjaman {{ $loan->item?->name ?? 'barang' }} oleh {{ $loan->user?->name ?? 'pengguna' }} akan dihapus. Stok dikembalikan jika peminjaman masih aktif."
                                                data-confirm-button="Ya, Hapus"
                                                data-confirm-variant="danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                @else
                                    <div class="text-end text-muted">-</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="cell-empty">
                                <i class="bi bi-inbox"></i>
                                <strong>Tidak ada data</strong>
                                <span>
                                    @if ($isAdmin)
                                        Belum ada peminjaman yang sesuai dengan pencarian atau filter.
                                    @else
                                        Anda belum memiliki peminjaman pada filter ini.
                                    @endif
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-table-footer :paginator="$loans" />
    </div>

    @if ($isAdmin)
        <div class="modal fade" id="createLoanModal" tabindex="-1" aria-labelledby="createLoanModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <form method="POST" action="{{ route('loans.store') }}" class="modal-content app-modal" data-submit-loading>
                    @csrf
                    <input type="hidden" name="_form" value="create_loan">

                    <div class="modal-header">
                        <h5 class="modal-title" id="createLoanModalTitle"><i class="bi bi-plus-circle me-2"></i>Tambah Peminjaman (Admin)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="loan_user_id" class="form-label">Peminjam <span class="required-star">*</span></label>
                                <select name="user_id" id="loan_user_id" class="form-select @error('user_id') is-invalid @enderror" data-autofocus required>
                                    <option value="">Pilih peminjam</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>
                                            {{ $user->name }} ({{ $user->role }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-form-error name="user_id" />
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="loan_item_id" class="form-label">Barang <span class="required-star">*</span></label>
                                <select name="item_id" id="loan_item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                                    <option value="">Pilih barang</option>
                                    @foreach ($availableItems as $item)
                                        <option value="{{ $item->id }}" @selected((string) old('item_id') === (string) $item->id)>
                                            {{ $item->name }} (stok: {{ \App\Support\Formatters::number($item->stock) }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-form-error name="item_id" />
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="loan_quantity" class="form-label">Jumlah <span class="required-star">*</span></label>
                                <input type="number" name="quantity" id="loan_quantity" value="{{ old('quantity', 1) }}" min="1" step="1"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       placeholder="cth: 1" required>
                                <x-form-error name="quantity" />
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="admin_loan_date" class="form-label">Tanggal Pinjam <span class="required-star">*</span></label>
                                <input type="date" name="loan_date" id="admin_loan_date" value="{{ old('loan_date', now()->toDateString()) }}"
                                       class="form-control @error('loan_date') is-invalid @enderror" placeholder="Pilih tanggal" required>
                                <x-form-error name="loan_date" />
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="admin_due_date" class="form-label">Jatuh Tempo <span class="required-star">*</span></label>
                                <input type="date" name="due_date" id="admin_due_date" value="{{ old('due_date', now()->addDays(7)->toDateString()) }}"
                                       class="form-control @error('due_date') is-invalid @enderror" placeholder="Pilih tanggal" required>
                                <x-form-error name="due_date" />
                            </div>
                        </div>

                        <div class="form-text mt-3">
                            Stok berkurang otomatis saat peminjaman disimpan. Jatuh tempo tidak boleh lebih awal dari tanggal pinjam.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="returnLoanModal" tabindex="-1" aria-labelledby="returnLoanModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST"
                      action="{{ $returnLoan ? route('loans.return.store', $returnLoan) : '#' }}"
                      class="modal-content app-modal"
                      id="returnLoanForm"
                      data-submit-loading>
                    @csrf
                    <input type="hidden" name="_return_loan_id" id="return_loan_id" value="{{ old('_return_loan_id') }}">

                    <div class="modal-header">
                        <h5 class="modal-title" id="returnLoanModalTitle"><i class="bi bi-arrow-counterclockwise me-2"></i>Kembalikan Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="demo-hint mb-3">
                            <strong id="returnItemName">{{ $returnLoan?->item?->name ?? 'Barang dipilih' }}</strong><br>
                            Peminjam: <strong id="returnUserName">{{ $returnLoan?->user?->name ?? '-' }}</strong>
                            &middot; Jumlah: <strong id="returnQuantity">{{ $returnLoan ? \App\Support\Formatters::number($returnLoan->quantity) : '-' }}</strong> unit
                        </div>

                        <div class="mb-3">
                            <label for="returned_at" class="form-label">Tanggal Kembali <span class="required-star">*</span></label>
                            <input type="date" name="returned_at" id="returned_at" value="{{ old('returned_at', now()->toDateString()) }}"
                                   class="form-control @error('returned_at') is-invalid @enderror" placeholder="Pilih tanggal" data-autofocus required>
                            <x-form-error name="returned_at" />
                        </div>

                        <div class="mb-3">
                            <label for="condition_on_return" class="form-label">Kondisi Saat Kembali <span class="required-star">*</span></label>
                            <select name="condition_on_return" id="condition_on_return" class="form-select @error('condition_on_return') is-invalid @enderror" required>
                                <option value="baik" @selected(old('condition_on_return', 'baik') === 'baik')>Baik</option>
                                <option value="rusak ringan" @selected(old('condition_on_return') === 'rusak ringan')>Rusak Ringan</option>
                                <option value="rusak berat" @selected(old('condition_on_return') === 'rusak berat')>Rusak Berat</option>
                            </select>
                            <x-form-error name="condition_on_return" />
                        </div>

                        <div>
                            <label for="return_notes" class="form-label">Catatan</label>
                            <textarea name="notes" id="return_notes" rows="3"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="cth: Dikembalikan tepat waktu">{{ old('notes') }}</textarea>
                            <x-form-error name="notes" />
                        </div>

                        <div class="form-text mt-3">
                            Status peminjaman akan berubah menjadi <strong>dikembalikan</strong> dan stok bertambah otomatis.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Kembalikan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const returnForm = document.getElementById('returnLoanForm');

            document.querySelectorAll('[data-return-button]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (!returnForm) {
                        return;
                    }

                    returnForm.action = button.dataset.action;
                    document.getElementById('return_loan_id').value = button.dataset.id;
                    document.getElementById('returnItemName').textContent = button.dataset.item;
                    document.getElementById('returnUserName').textContent = button.dataset.user;
                    document.getElementById('returnQuantity').textContent = button.dataset.quantity;
                    document.getElementById('returned_at').min = button.dataset.loanDate;
                    window.openModal('returnLoanModal');
                });
            });

            @if (old('_form') === 'create_loan')
                window.openModal('createLoanModal');
            @endif

            @if (old('_return_loan_id'))
                window.openModal('returnLoanModal');
            @endif
        });
    </script>
@endpush
