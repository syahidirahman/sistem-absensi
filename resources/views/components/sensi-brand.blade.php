<style>
    .sensi-floating-brand {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 1020;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .16);
        pointer-events: none;
    }

    .sensi-floating-brand img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    @media (max-width: 767.98px) {
        .sensi-floating-brand {
            right: max(12px, env(safe-area-inset-right));
            bottom: max(12px, env(safe-area-inset-bottom));
            width: 38px;
            height: 38px;
            border-radius: 10px;
        }
    }
</style>

<div class="sensi-floating-brand" aria-label="SENSI - Sistem Presensi">
    <img src="{{ asset('images/sensi-logo.svg') }}" alt="Logo SENSI">
</div>
