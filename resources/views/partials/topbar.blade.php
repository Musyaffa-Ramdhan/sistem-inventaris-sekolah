@php
    $user = auth()->user();
    $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<header class="app-topbar">
    <button type="button" class="topbar-toggle" id="sidebarToggle" aria-label="Buka menu" aria-expanded="false">
        <i class="bi bi-list"></i>
    </button>

    <div class="topbar-heading">
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>
        <p class="page-subtitle">@yield('subtitle', 'Sistem Inventaris Sekolah')</p>
    </div>

    <div class="dropdown ms-auto">
        <button class="user-menu dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="user-avatar">{{ $initial }}</span>
            <span class="user-copy">
                <strong>{{ $user->name }} ({{ $user->role }})</strong>
                <small>{{ $user->email }}</small>
            </span>
            <i class="bi bi-chevron-down user-chevron"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end user-dropdown">
            <li class="dropdown-header">
                <span class="d-block fw-semibold text-dark">{{ $user->name }}</span>
                <span class="text-muted small">{{ $user->email }}</span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <button type="button"
                        class="dropdown-item text-danger"
                        data-confirm-action="{{ route('logout') }}"
                        data-confirm-method="POST"
                        data-confirm-title="Keluar dari Sistem?"
                        data-confirm-message="Anda yakin ingin keluar dari akun {{ $user->name }}?"
                        data-confirm-button="Ya, Keluar"
                        data-confirm-variant="danger">
                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                </button>
            </li>
        </ul>
    </div>
</header>
