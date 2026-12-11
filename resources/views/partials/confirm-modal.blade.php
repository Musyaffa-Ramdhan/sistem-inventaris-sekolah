<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
            <div class="modal-body p-4">
                <div class="confirm-icon" id="confirmIcon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h5 class="modal-title text-center mt-3" id="confirmModalTitle">Konfirmasi</h5>
                <p class="text-muted text-center mt-2 mb-4" id="confirmMessage">Apakah Anda yakin?</p>

                <form method="POST" action="#" id="confirmForm">
                    @csrf
                    <input type="hidden" name="_method" id="confirmMethod" value="DELETE">
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger px-4" id="confirmButton">Ya, Lanjutkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
