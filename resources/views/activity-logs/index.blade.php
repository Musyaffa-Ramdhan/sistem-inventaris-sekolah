@extends('layouts.app')

@section('title', 'Activity Log')
@section('subtitle', 'Jejak aktivitas pengguna sistem')

@section('content')
    @php
        $actionMap = [
            'login' => ['Masuk', 'info', 'bi-box-arrow-in-right'],
            'logout' => ['Keluar', 'secondary', 'bi-box-arrow-right'],
            'create_item' => ['Tambah Barang', 'success', 'bi-plus-circle'],
            'update_item' => ['Ubah Barang', 'warning', 'bi-pencil-square'],
            'delete_item' => ['Hapus Barang', 'danger', 'bi-trash'],
            'create_category' => ['Tambah Kategori', 'success', 'bi-plus-circle'],
            'update_category' => ['Ubah Kategori', 'warning', 'bi-pencil-square'],
            'delete_category' => ['Hapus Kategori', 'danger', 'bi-trash'],
            'create_loan' => ['Pinjam Barang', 'success', 'bi-arrow-left-right'],
            'update_loan' => ['Ubah Peminjaman', 'warning', 'bi-pencil-square'],
            'delete_loan' => ['Hapus Peminjaman', 'danger', 'bi-trash'],
            'return_item' => ['Kembalikan Barang', 'success', 'bi-arrow-counterclockwise'],
            'create_user' => ['Tambah Pengguna', 'success', 'bi-person-plus'],
            'update_user' => ['Ubah Pengguna', 'warning', 'bi-person-gear'],
            'delete_user' => ['Hapus Pengguna', 'danger', 'bi-person-dash'],
        ];
    @endphp

    <x-breadcrumbs :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Activity Log']]" />

    <div class="card app-card">
        <div class="card-header app-card-header">
            <div class="me-auto">
                <h2 class="card-title">Activity Log</h2>
                <p class="card-subtitle">Mencatat aktivitas masuk, keluar, tambah, ubah, hapus, pinjam, dan kembalikan.</p>
            </div>
            <span class="badge badge-soft-info"><i class="bi bi-clock-history"></i> {{ \App\Support\Formatters::number($logs->total()) }} aktivitas</span>
        </div>

        <x-table-toolbar :search="$search" :sort="$sort" :direction="$direction" placeholder="Cari aksi, deskripsi, atau pengguna...">
            <select name="action" class="form-select form-select-sm" aria-label="Filter aksi" data-auto-submit>
                <option value="">Semua Aksi</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected($actionFilter === $action)>
                        {{ $actionMap[$action][0] ?? $action }}
                    </option>
                @endforeach
            </select>
        </x-table-toolbar>

        <div class="table-responsive">
            <table class="table app-table">
                <thead>
                    <tr>
                        <x-sortable-th column="id" label="#" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="user" label="Pengguna" :sort="$sort" :direction="$direction" />
                        <x-sortable-th column="action" label="Aksi" :sort="$sort" :direction="$direction" />
                        <th scope="col">Deskripsi</th>
                        <x-sortable-th column="created_at" label="Waktu" :sort="$sort" :direction="$direction" />
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $config = $actionMap[$log->action] ?? [\Illuminate\Support\Str::headline($log->action), 'secondary', 'bi-activity'];
                        @endphp
                        <tr>
                            <td class="cell-muted">{{ \App\Support\Formatters::number($logs->firstItem() + $loop->index) }}</td>
                            <td>
                                <span class="cell-strong">{{ $log->user?->name ?? 'Pengguna dihapus' }}</span>
                                @if ($log->user)
                                    <x-role-badge :role="$log->user->role" />
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill badge-soft-{{ $config[1] }}">
                                    <i class="bi {{ $config[2] }}"></i> {{ $config[0] }}
                                </span>
                            </td>
                            <td>
                                <span class="d-inline-block text-wrap" style="max-width: 440px;">{{ $log->description }}</span>
                            </td>
                            <td class="cell-muted">{{ \App\Support\Formatters::datetime($log->created_at) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="cell-empty">
                                <i class="bi bi-inbox"></i>
                                <strong>Tidak ada data</strong>
                                <span>Belum ada aktivitas yang sesuai dengan pencarian atau filter.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-table-footer :paginator="$logs" />
    </div>
@endsection
