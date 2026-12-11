@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
@endphp

<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <span class="brand-icon"><i class="bi bi-box-seam"></i></span>
        <span class="brand-text">
            <strong>INVENTARIS</strong>
            <small>Sekolah</small>
        </span>
    </div>

    <div class="sidebar-scroll">
        <div class="sidebar-label">Menu Utama</div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="sidebar-link-icon"><i class="bi bi-speedometer2"></i></span>
                <span class="sidebar-link-text">Dashboard</span>
            </a>
            <a href="{{ route('items.index') }}" class="sidebar-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <span class="sidebar-link-icon"><i class="bi bi-box-seam"></i></span>
                <span class="sidebar-link-text">Barang</span>
            </a>

            @if ($isAdmin)
                <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <span class="sidebar-link-icon"><i class="bi bi-tags"></i></span>
                    <span class="sidebar-link-text">Kategori</span>
                </a>
            @endif

            <a href="{{ route('loans.index') }}" class="sidebar-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                <span class="sidebar-link-icon"><i class="bi bi-arrow-left-right"></i></span>
                <span class="sidebar-link-text">Peminjaman</span>
            </a>

            @if ($isAdmin)
                <div class="sidebar-label">Administrasi</div>
                <a href="{{ route('returns.index') }}" class="sidebar-link {{ request()->routeIs('returns.*') ? 'active' : '' }}">
                    <span class="sidebar-link-icon"><i class="bi bi-arrow-counterclockwise"></i></span>
                    <span class="sidebar-link-text">Pengembalian</span>
                </a>
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <span class="sidebar-link-icon"><i class="bi bi-people"></i></span>
                    <span class="sidebar-link-text">Manajemen User</span>
                </a>
                <a href="{{ route('activity-logs.index') }}" class="sidebar-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <span class="sidebar-link-icon"><i class="bi bi-clock-history"></i></span>
                    <span class="sidebar-link-text">Activity Log</span>
                </a>
            @endif
        </nav>
    </div>

    <div class="sidebar-footer">
        <button type="button" class="sidebar-collapse-btn" id="sidebarCollapse" aria-label="Lipat menu">
            <i class="bi bi-chevron-double-left"></i>
            <span>Lipat menu</span>
        </button>
    </div>
</aside>
