@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan kondisi inventaris sekolah')

@section('content')
    <x-breadcrumbs :items="[['label' => 'Dashboard']]" />

    <section class="welcome-banner">
        <div>
            <span class="welcome-eyebrow"><i class="bi bi-stars"></i> Selamat datang</span>
            <h2>Halo, {{ auth()->user()->name }}!</h2>
            <p>
                @if (auth()->user()->isAdmin())
                    Pantau stok, peminjaman, dan aktivitas inventaris sekolah dari satu tempat.
                @else
                    Lihat ringkasan inventaris dan riwayat peminjaman Anda di sini.
                @endif
            </p>
        </div>
        <div class="welcome-date">
            <i class="bi bi-calendar3"></i>
            {{ now()->locale('id')->translatedFormat('l, j F Y') }}
        </div>
    </section>

    @if (auth()->user()->isAdmin())
        <div class="row g-3 stats-grid">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-blue">
                <div class="stat-top">
                    <div>
                        <p class="stat-label">Total Barang</p>
                        <p class="stat-value">{{ \App\Support\Formatters::number($totalItems) }}</p>
                    </div>
                    <span class="stat-icon"><i class="bi bi-box-seam"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-green">
                <div class="stat-top">
                    <div>
                        <p class="stat-label">Total Stok</p>
                        <p class="stat-value">{{ \App\Support\Formatters::number($totalStock) }}</p>
                    </div>
                    <span class="stat-icon"><i class="bi bi-boxes"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-amber">
                <div class="stat-top">
                    <div>
                        <p class="stat-label">Sedang Dipinjam</p>
                        <p class="stat-value">{{ \App\Support\Formatters::number($activeLoans) }}</p>
                    </div>
                    <span class="stat-icon"><i class="bi bi-arrow-left-right"></i></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-red">
                <div class="stat-top">
                    <div>
                        <p class="stat-label">Terlambat</p>
                        <p class="stat-value">{{ \App\Support\Formatters::number($overdueLoans) }}</p>
                    </div>
                    <span class="stat-icon"><i class="bi bi-exclamation-triangle"></i></span>
                </div>
            </div>
        </div>
        </div>
    @else
        <div class="row g-3 stats-grid">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-amber">
                    <div class="stat-top">
                        <div>
                            <p class="stat-label">Peminjaman Aktif Saya</p>
                            <p class="stat-value">{{ \App\Support\Formatters::number($myActiveLoans) }}</p>
                        </div>
                        <span class="stat-icon"><i class="bi bi-arrow-left-right"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-red">
                    <div class="stat-top">
                        <div>
                            <p class="stat-label">Terlambat Saya</p>
                            <p class="stat-value">{{ \App\Support\Formatters::number($myOverdueLoans) }}</p>
                        </div>
                        <span class="stat-icon"><i class="bi bi-exclamation-triangle"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-green">
                    <div class="stat-top">
                        <div>
                            <p class="stat-label">Sudah Dikembalikan</p>
                            <p class="stat-value">{{ \App\Support\Formatters::number($myReturnedLoans) }}</p>
                        </div>
                        <span class="stat-icon"><i class="bi bi-check2-circle"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-blue">
                    <div class="stat-top">
                        <div>
                            <p class="stat-label">Barang Tersedia</p>
                            <p class="stat-value">{{ \App\Support\Formatters::number($availableItems) }}</p>
                        </div>
                        <span class="stat-icon"><i class="bi bi-box-seam"></i></span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (auth()->user()->isAdmin())
        <div class="row g-3">
            <div class="col-12 col-xl-6">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h3 class="panel-title">Barang Paling Sering Dipinjam</h3>
                            <p class="panel-subtitle">Diurutkan dari total unit yang dipinjam</p>
                        </div>
                        <span class="badge badge-soft-info">5 teratas</span>
                    </div>
                    <div class="panel-body">
                        @php
                            $maxItem = max(1, (int) ($topItems->max('total_quantity') ?? 1));
                        @endphp
                        @forelse ($topItems as $index => $row)
                            <div class="rank-item {{ $loop->first ? '' : 'mt-3' }}">
                                <span class="rank-number">{{ $index + 1 }}</span>
                                <div class="rank-main">
                                    <div class="rank-head">
                                        <span class="rank-name">{{ $row->name }}</span>
                                        <span class="rank-value">{{ \App\Support\Formatters::number($row->total_quantity) }}x</span>
                                    </div>
                                    <div class="rank-bar">
                                        <span style="width: {{ max(8, round(($row->total_quantity / $maxItem) * 100)) }}%"></span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-panel">
                                <i class="bi bi-inbox"></i>
                                <span>Belum ada data peminjaman.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="panel-card">
                    <div class="panel-header">
                        <div>
                            <h3 class="panel-title">Pengguna Paling Aktif</h3>
                            <p class="panel-subtitle">Diurutkan dari jumlah transaksi peminjaman</p>
                        </div>
                        <span class="badge badge-soft-success">5 teratas</span>
                    </div>
                    <div class="panel-body">
                        @php
                            $maxUser = max(1, (int) ($topUsers->max('total_loans') ?? 1));
                        @endphp
                        @forelse ($topUsers as $index => $row)
                            <div class="rank-item {{ $loop->first ? '' : 'mt-3' }}">
                                <span class="rank-number">{{ $index + 1 }}</span>
                                <div class="rank-main">
                                    <div class="rank-head">
                                        <span class="rank-name">{{ $row->name }}</span>
                                        <span class="rank-value">{{ \App\Support\Formatters::number($row->total_loans) }}x</span>
                                    </div>
                                    <div class="rank-bar rank-green">
                                        <span style="width: {{ max(8, round(($row->total_loans / $maxUser) * 100)) }}%"></span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-panel">
                                <i class="bi bi-people"></i>
                                <span>Belum ada transaksi peminjaman.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Riwayat Peminjaman Saya (5 terakhir)</h3>
                    <p class="panel-subtitle">Peminjaman aktif Anda: {{ \App\Support\Formatters::number($myActiveLoans) }}</p>
                </div>
                <a href="{{ route('loans.index') }}" class="btn btn-sm btn-light">
                    Lihat semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table app-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($myLoans as $loan)
                            <tr>
                                <td>
                                    <span class="cell-strong">{{ $loan->item?->name ?? 'Barang dihapus' }}</span>
                                    <span class="cell-muted">({{ \App\Support\Formatters::number($loan->quantity) }})</span>
                                </td>
                                <td>{{ \App\Support\Formatters::date($loan->loan_date) }}</td>
                                <td>{{ \App\Support\Formatters::date($loan->due_date) }}</td>
                                <td><x-status-badge :status="$loan->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="cell-empty">
                                    <i class="bi bi-inbox"></i>
                                    <strong>Belum ada data</strong>
                                    <span>Anda belum pernah meminjam barang.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="alert alert-info d-flex align-items-center gap-2 mt-3" role="alert">
            <i class="bi bi-info-circle-fill"></i>
            <div>
                Ingin meminjam barang? Buka menu <a href="{{ route('items.index') }}" class="fw-bold">Barang</a>
                lalu tekan tombol <strong>Pinjam</strong> pada barang yang tersedia.
            </div>
        </div>
    @endif
@endsection
