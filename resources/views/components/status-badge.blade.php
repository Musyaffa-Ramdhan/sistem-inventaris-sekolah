@props(['status'])

@php
    $map = [
        'dipinjam' => ['warning', 'Dipinjam', 'bi-hourglass-split'],
        'dikembalikan' => ['success', 'Dikembalikan', 'bi-check-circle'],
        'terlambat' => ['danger', 'Terlambat', 'bi-exclamation-triangle'],
        'baik' => ['success', 'Baik', 'bi-check-circle'],
        'rusak ringan' => ['warning', 'Rusak Ringan', 'bi-tools'],
        'rusak berat' => ['danger', 'Rusak Berat', 'bi-x-octagon'],
    ];

    $config = $map[$status] ?? ['secondary', ucfirst((string) $status), 'bi-dash-circle'];
@endphp

<span class="badge rounded-pill badge-soft-{{ $config[0] }}">
    <i class="bi {{ $config[2] }}"></i>
    {{ $config[1] }}
</span>
