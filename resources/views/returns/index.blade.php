@extends('layouts.app')

@section('title', 'Pengembalian')
@section('subtitle', 'Riwayat pengembalian barang inventaris')

@section('content')
    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Pengembalian']]" />

    <div class="card app-card">
        <div class="card-header app-card-header">
            <div class="me-auto">
                <h2 class="card-title">Riwayat Pengembalian</h2>
                <p class="card-subtitle">Setiap peminjaman hanya memiliki satu catatan pengembalian.</p>
            </div>
            <a href="{{ route('loans.index', ['status' => 'dipinjam']) }}" class="btn btn-light">
                <i class="bi bi-arrow-left-right me-1"></i> Peminjaman Aktif
            </a>
        </div>

        <x-table-toolbar :search="$search" :sort="$sort" :direction="$direction" placeholder="Cari peminjam, barang, atau catatan...">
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
                        <x-sortable-th column="user" label="Peminjam" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="item" label="Barang" :sort="$sort" :direction="$direction" />
                        <th scope="col" class="text-end">Jumlah</th>
                        <x-sortable-th column="returned_at" label="Tanggal Kembali" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="condition" label="Kondisi" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="notes" label="Catatan" :sort="$sort" :direction="$direction" />
                    </tr>
                </thead>
                <tbody>
                    @forelse ($returns as $return)
                        <tr>
                            <td class="cell-muted">{{ \App\Support\Formatters::number($returns->firstItem() + $loop->index) }}</td>
                            <td class="cell-strong">{{ $return->loan?->user?->name ?? 'Pengguna dihapus' }}</td>
                            <td>
                                <span class="cell-strong">{{ $return->loan?->item?->name ?? 'Barang dihapus' }}</span>
                                <span class="cell-code ms-1">{{ $return->loan?->item?->code ?? '-' }}</span>
                            </td>
                            <td class="text-end fw-bold">{{ \App\Support\Formatters::number($return->loan?->quantity ?? 0) }}</td>
                            <td>{{ \App\Support\Formatters::date($return->returned_at) }}</td>
                            <td><x-status-badge :status="$return->condition_on_return" /></td>
                            <td>
                                <span class="cell-muted">{{ $return->notes ?: '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="cell-empty">
                                <i class="bi bi-inbox"></i>
                                <strong>Tidak ada data</strong>
                                <span>Belum ada pengembalian yang sesuai dengan pencarian atau filter.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-table-footer :paginator="$returns" />
    </div>
@endsection
