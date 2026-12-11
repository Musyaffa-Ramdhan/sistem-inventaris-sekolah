<div class="toast-stack" aria-live="polite" aria-atomic="true">
    @if (session('success'))
        <div class="app-toast app-toast-success" role="status" data-toast>
            <span class="app-toast-icon"><i class="bi bi-check-lg"></i></span>
            <div class="app-toast-body">
                <strong>Berhasil</strong>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="app-toast-close" data-toast-close aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="app-toast app-toast-error" role="alert" data-toast>
            <span class="app-toast-icon"><i class="bi bi-x-lg"></i></span>
            <div class="app-toast-body">
                <strong>Gagal</strong>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" class="app-toast-close" data-toast-close aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    @if ($errors->any() && ! session('error') && ! session('success'))
        <div class="app-toast app-toast-error" role="alert" data-toast>
            <span class="app-toast-icon"><i class="bi bi-exclamation-lg"></i></span>
            <div class="app-toast-body">
                <strong>Periksa isian</strong>
                <span>Beberapa isian belum sesuai. Silakan periksa kembali formulir.</span>
            </div>
            <button type="button" class="app-toast-close" data-toast-close aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif
</div>
