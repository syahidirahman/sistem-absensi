
<style>
    .app-toast-container {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 20000;
        display: flex;
        flex-direction: column;
        gap: 12px;
        width: min(390px, calc(100vw - 32px));
        pointer-events: none;
    }

    .app-toast {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 16px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 12px 35px rgba(0,0,0,.13);
        pointer-events: auto;
        animation: appToastIn .3s ease forwards;
    }

    .app-toast-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        font-size: 19px;
        font-weight: 700;
    }

    .app-toast-content {
        flex: 1;
        min-width: 0;
    }

    .app-toast-title {
        margin: 0 0 3px;
        font-size: 14px;
        font-weight: 700;
        color: #172033;
    }

    .app-toast-message {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .app-toast-close {
        border: 0;
        background: transparent;
        color: #94a3b8;
        font-size: 20px;
        cursor: pointer;
        line-height: 1;
    }

    .app-toast-progress {
        height: 3px;
        margin-top: 12px;
        border-radius: 10px;
        animation: appToastProgress 4.5s linear forwards;
    }

    .app-toast-success .app-toast-icon {
        background: #dcfce7;
        color: #15803d;
    }
    .app-toast-success .app-toast-progress { background: #16a34a; }

    .app-toast-error .app-toast-icon {
        background: #fee2e2;
        color: #dc2626;
    }
    .app-toast-error .app-toast-progress { background: #dc2626; }

    .app-toast-warning .app-toast-icon {
        background: #fef3c7;
        color: #d97706;
    }
    .app-toast-warning .app-toast-progress { background: #d97706; }

    .app-toast-info .app-toast-icon {
        background: #dbeafe;
        color: #2563eb;
    }
    .app-toast-info .app-toast-progress { background: #2563eb; }

    @keyframes appToastIn {
        from { opacity: 0; transform: translateX(25px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes appToastOut {
        to { opacity: 0; transform: translateX(25px); }
    }

    @keyframes appToastProgress {
        from { width: 100%; }
        to { width: 0%; }
    }

    .app-confirm-backdrop {
        position: fixed;
        inset: 0;
        z-index: 20001;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(4px);
    }

    .app-confirm-backdrop.is-visible {
        display: flex;
    }

    .app-confirm-box {
        width: min(420px, 100%);
        padding: 25px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
        animation: appToastIn .2s ease;
    }

    .app-confirm-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        margin-bottom: 15px;
        border-radius: 14px;
        background: #fee2e2;
        color: #dc2626;
        font-size: 23px;
    }

    .app-confirm-title {
        margin-bottom: 8px;
        color: #172033;
        font-size: 18px;
        font-weight: 700;
    }

    .app-confirm-message {
        margin-bottom: 23px;
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .app-confirm-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .app-confirm-actions button {
        padding: 10px 17px;
        border: 0;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .app-confirm-cancel {
        background: #f1f5f9;
        color: #475569;
    }

    .app-confirm-accept {
        background: #dc2626;
        color: #fff;
    }

    @media (max-width: 576px) {
        .app-toast-container {
            top: 12px;
            right: 12px;
            width: calc(100vw - 24px);
        }
    }
</style>

<div class="app-toast-container" id="appToastContainer"></div>

<div class="app-confirm-backdrop" id="appConfirmBackdrop"
     role="dialog" aria-modal="true" aria-labelledby="appConfirmTitle">
    <div class="app-confirm-box">
        <div class="app-confirm-icon">!</div>
        <h5 class="app-confirm-title" id="appConfirmTitle">Konfirmasi tindakan</h5>
        <p class="app-confirm-message" id="appConfirmMessage">
            Apakah Anda yakin ingin melanjutkan?
        </p>
        <div class="app-confirm-actions">
            <button type="button" class="app-confirm-cancel" id="appConfirmCancel">
                Batal
            </button>
            <button type="button" class="app-confirm-accept" id="appConfirmAccept">
                Ya, lanjutkan
            </button>
        </div>
    </div>
</div>

@if(session('success'))
    <div data-app-toast="success" data-message="{{ session('success') }}" hidden></div>
@endif

@if(session('error'))
    <div data-app-toast="error" data-message="{{ session('error') }}" hidden></div>
@endif

@if($errors->any())
    @foreach($errors->all() as $error)
        <div data-app-toast="error" data-message="{{ $error }}" hidden></div>
    @endforeach
@endif

<script>
(function () {
    'use strict';

    const container = document.getElementById('appToastContainer');

    window.showToast = function (message, type = 'info', duration = 4500) {
        const types = {
    success: { title: 'Berhasil!', icon: 'OK' },
    error: { title: 'Gagal!', icon: 'X' },
    warning: { title: 'Perhatian!', icon: '!' },
    info: { title: 'Informasi', icon: 'i' }
};

        const selected = types[type] || types.info;
        const toast = document.createElement('div');

        toast.className = 'app-toast app-toast-' + type;

        const icon = document.createElement('div');
        icon.className = 'app-toast-icon';
        icon.textContent = selected.icon;

        const content = document.createElement('div');
        content.className = 'app-toast-content';

        const title = document.createElement('p');
        title.className = 'app-toast-title';
        title.textContent = selected.title;

        const text = document.createElement('p');
        text.className = 'app-toast-message';
        text.textContent = String(message ?? '');

        const progress = document.createElement('div');
        progress.className = 'app-toast-progress';

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'app-toast-close';
        close.setAttribute('aria-label', 'Tutup');
        close.textContent = 'x';

        content.append(title, text, progress);
        toast.append(icon, content, close);
        container.appendChild(toast);

        let timer;

        function removeToast() {
            clearTimeout(timer);
            toast.style.animation = 'appToastOut .25s ease forwards';
            setTimeout(() => toast.remove(), 250);
        }

        close.addEventListener('click', removeToast);
        timer = setTimeout(removeToast, Math.max(1000, duration));
    };

    // Tampilkan pesan dari Laravel session.
    document.querySelectorAll('[data-app-toast]').forEach(function (item) {
        window.showToast(
            item.dataset.message,
            item.dataset.appToast
        );
    });

    // Tampilkan notifikasi yang dibawa dari halaman sebelumnya.
    try {
        const pendingToast = sessionStorage.getItem('appToastAfterRedirect');

        if (pendingToast) {
            sessionStorage.removeItem('appToastAfterRedirect');

            const notification = JSON.parse(pendingToast);

            window.showToast(
                notification.message,
                notification.type || 'success'
            );
        }
    } catch (error) {
        console.error('Gagal menampilkan notifikasi:', error);
    }

    // Sistem konfirmasi penghapusan.
    const backdrop = document.getElementById('appConfirmBackdrop');
    const message = document.getElementById('appConfirmMessage');
    const cancel = document.getElementById('appConfirmCancel');
    const accept = document.getElementById('appConfirmAccept');

    let pendingForm = null;
    let pendingSubmitter = null;

    function closeConfirm() {
        backdrop.classList.remove('is-visible');
        pendingForm = null;
        pendingSubmitter = null;
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;
        if (!form.hasAttribute('data-confirm')) return;

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();

        pendingForm = form;
        pendingSubmitter = event.submitter || null;
        message.textContent = form.dataset.confirm ||
            'Apakah Anda yakin ingin melanjutkan?';

        backdrop.classList.add('is-visible');
    }, true);

    cancel.addEventListener('click', closeConfirm);

    accept.addEventListener('click', function () {
        if (!pendingForm) return;

        const form = pendingForm;
        const submitter = pendingSubmitter;

        closeConfirm();

        form.dataset.confirmed = 'true';

        if (submitter && submitter.form === form) {
            form.requestSubmit(submitter);
        } else {
            form.requestSubmit();
        }
    });

    backdrop.addEventListener('click', function (event) {
        if (event.target === backdrop) closeConfirm();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && backdrop.classList.contains('is-visible')) {
            closeConfirm();
        }
    });
})();
</script>
