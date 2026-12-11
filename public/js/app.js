(function () {
    'use strict';

    const body = document.body;
    const mobileBreakpoint = 992;

    function isMobile() {
        return window.innerWidth < mobileBreakpoint;
    }

    function closeMobileSidebar() {
        body.classList.remove('sidebar-open');
    }

    function toggleSidebar() {
        if (isMobile()) {
            body.classList.toggle('sidebar-open');
        } else {
            body.classList.toggle('sidebar-collapsed');
            localStorage.setItem(
                'sidebarCollapsed',
                body.classList.contains('sidebar-collapsed') ? '1' : '0'
            );
        }
    }

    if (!isMobile() && localStorage.getItem('sidebarCollapsed') === '1') {
        body.classList.add('sidebar-collapsed');
    }

    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }

    if (sidebarCollapse) {
        sidebarCollapse.addEventListener('click', toggleSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeMobileSidebar);
    }

    document.querySelectorAll('.sidebar-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) {
                closeMobileSidebar();
            }
        });
    });

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            closeMobileSidebar();
        }
    });

    document.querySelectorAll('[data-auto-submit]').forEach(function (field) {
        field.addEventListener('change', function () {
            if (field.form) {
                field.form.submit();
            }
        });
    });

    const confirmElement = document.getElementById('confirmModal');

    if (confirmElement) {
        const confirmModal = bootstrap.Modal.getOrCreateInstance(confirmElement);
        const confirmForm = document.getElementById('confirmForm');
        const confirmTitle = document.getElementById('confirmModalTitle');
        const confirmMessage = document.getElementById('confirmMessage');
        const confirmButton = document.getElementById('confirmButton');
        const confirmMethod = document.getElementById('confirmMethod');
        const confirmIcon = document.getElementById('confirmIcon');

        document.querySelectorAll('[data-confirm-action]').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                const variant = button.dataset.confirmVariant || 'danger';
                const iconMap = {
                    danger: 'bi-exclamation-triangle',
                    success: 'bi-check-circle',
                    primary: 'bi-question-circle'
                };

                confirmForm.action = button.dataset.confirmAction;
                confirmMethod.value = button.dataset.confirmMethod || 'POST';
                confirmTitle.textContent = button.dataset.confirmTitle || 'Konfirmasi';
                confirmMessage.textContent = button.dataset.confirmMessage || 'Apakah Anda yakin?';
                confirmButton.textContent = button.dataset.confirmButton || 'Ya, Lanjutkan';
                confirmButton.className = 'btn px-4 btn-' + variant;
                confirmIcon.className = 'confirm-icon confirm-' + variant;
                confirmIcon.innerHTML = '<i class="bi ' + (iconMap[variant] || iconMap.danger) + '"></i>';

                confirmModal.show();
            });
        });
    }

    document.querySelectorAll('[data-toast]').forEach(function (toast) {
        const closeButton = toast.querySelector('[data-toast-close]');

        function removeToast() {
            toast.classList.add('toast-hide');
            window.setTimeout(function () {
                toast.remove();
            }, 260);
        }

        if (closeButton) {
            closeButton.addEventListener('click', removeToast);
        }

        window.setTimeout(removeToast, 5200);
    });

    document.querySelectorAll('.modal').forEach(function (modalElement) {
        modalElement.addEventListener('shown.bs.modal', function () {
            const focusTarget = modalElement.querySelector('[data-autofocus]')
                || modalElement.querySelector('input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])');

            if (focusTarget) {
                focusTarget.focus();
            }
        });
    });

    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
        bootstrap.Tooltip.getOrCreateInstance(element);
    });

    document.querySelectorAll('form[data-submit-loading]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const submitButton = form.querySelector('button[type="submit"]');

            if (!submitButton) {
                return;
            }

            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memproses...';
        });
    });

    window.openModal = function (id) {
        const element = document.getElementById(id);

        if (element) {
            bootstrap.Modal.getOrCreateInstance(element).show();
        }
    };
})();
