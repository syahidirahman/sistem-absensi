<style>
    .sensi-floating-brand {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 1020;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        overflow: visible;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .16);
        pointer-events: auto;
        cursor: pointer;
    }

    .sensi-floating-brand img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 12px;
    }

    .sensi-floating-brand::after {
        content: attr(data-tooltip);
        position: absolute;
        right: calc(100% + 10px);
        bottom: 50%;
        transform: translateY(50%) translateX(5px);
        padding: 9px 13px;
        border-radius: 8px;
        background: #17191D;
        color: #ffffff;
        font-family: Arial, sans-serif;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: opacity .2s ease, transform .2s ease, visibility .2s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
    }

    .sensi-floating-brand:hover::after,
    .sensi-floating-brand:focus-visible::after {
        opacity: 1;
        visibility: visible;
        transform: translateY(50%) translateX(0);
    }

    .sensi-floating-brand:focus-visible {
        outline: 2px solid #FFD43B;
        outline-offset: 4px;
    }

    @media (max-width: 767.98px) {
        .sensi-floating-brand {
            right: max(12px, env(safe-area-inset-right));
            bottom: max(12px, env(safe-area-inset-bottom));
            width: 38px;
            height: 38px;
            border-radius: 10px;
        }

        .sensi-floating-brand img {
            border-radius: 10px;
        }

        .sensi-floating-brand::after {
            font-size: 11px;
            padding: 8px 10px;
        }
    }
</style>

<div
    class="sensi-floating-brand"
    data-tooltip="SENSI - Sistem Presensi"
    title="SENSI - Sistem Presensi"
    aria-label="SENSI - Sistem Presensi"
    role="img"
    tabindex="0"
>
    <img src="{{ asset('images/sensi-logo.svg') }}" alt="Logo SENSI" width="46" height="46">
</div>
