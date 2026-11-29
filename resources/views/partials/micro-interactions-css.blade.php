<style>
/* ============================================================
   Global micro-interaction layer — additive & design-safe
   Loaded BEFORE the page styles stack so existing page styles win.
   ============================================================ */
:root {
    --mi-ease: cubic-bezier(.22, 1, .36, 1);
    --mi-fast: .18s;
    --mi-normal: .28s;
}

/* Anchor offsets for the sticky header (no layout shift) */
html { scroll-behavior: auto; scroll-padding-top: 84px; }

/* Keyboard affordance without touching styled inputs */
a:focus-visible,
button:focus-visible,
[role="button"]:focus-visible,
.nav-item:focus-visible {
    outline: 2px solid rgba(255, 56, 92, .48);
    outline-offset: 2px;
}

/* ---------- Buttons, pills & tab triggers ---------- */
body .btn,
body .pill-btn,
body .btn-clean-search,
body .btn-detail,
body .btn-pay-midtrans,
body .btn-quick-role,
body .btn-toggle-sidebar,
body .filter-tab,
body .period-tab,
body .pager-link,
body .mobile-toggle,
body [data-mi-ripple] {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    -webkit-tap-highlight-color: transparent;
    transition: transform var(--mi-fast) ease,
                scale var(--mi-fast) var(--mi-ease),
                translate var(--mi-fast) var(--mi-ease),
                box-shadow var(--mi-normal) ease,
                background-color var(--mi-normal) ease,
                border-color var(--mi-normal) ease,
                color var(--mi-normal) ease,
                filter var(--mi-fast) ease;
}

body .btn:active,
body .pill-btn:active,
body .btn-clean-search:active,
body .btn-detail:active,
body .btn-pay-midtrans:active,
body .btn-quick-role:active,
body .btn-toggle-sidebar:active,
body .filter-tab:active,
body .period-tab:active,
body .pager-link:active,
body .mobile-toggle:active,
body .is-pressed {
    scale: .97;
}

body .btn:disabled,
body button[disabled] {
    opacity: .55;
    filter: grayscale(.25);
    cursor: not-allowed;
}

/* Ripple ink */
.mi-ripple {
    position: absolute;
    z-index: -1;
    border-radius: 50%;
    pointer-events: none;
    background: rgba(255, 255, 255, .55);
    transform: scale(0);
    opacity: .75;
    transition: transform .55s var(--mi-ease), opacity .55s ease;
    will-change: transform, opacity;
}
.mi-ripple.is-dark { background: rgba(17, 17, 17, .10); }
.mi-ripple.is-active { transform: scale(1); opacity: 0; }

/* Loading state on submit buttons */
body .btn.is-loading,
body button.is-loading {
    pointer-events: none;
    opacity: .82;
}
body .btn.is-loading::after,
body button.is-loading::after {
    content: "";
    width: 14px;
    height: 14px;
    margin-left: 2px;
    border-radius: 50%;
    border: 2px solid currentColor;
    border-right-color: transparent;
    animation: mi-spin .7s linear infinite;
}
@keyframes mi-spin { to { rotate: 360deg; } }

/* ---------- Cards: lift + shadow transition ---------- */
body .card,
body .auth-card,
body .empty-state,
body .decision-box,
body .proof-box,
body .booking-card-clean,
body .summary-card,
body .order-card {
    transition: transform var(--mi-normal) ease,
                translate var(--mi-normal) var(--mi-ease),
                box-shadow var(--mi-normal) ease,
                border-color var(--mi-normal) ease;
}

body .stat-card,
body .menu-card,
body .airbnb-card,
body .paket-card,
body .order-card,
body .summary-card,
body .booking-card-clean {
    transition: transform var(--mi-normal) ease,
                translate var(--mi-normal) var(--mi-ease),
                box-shadow var(--mi-normal) ease,
                border-color var(--mi-normal) ease,
                filter var(--mi-normal) ease;
}

@media (hover: hover) and (pointer: fine) {
    body .card:hover,
    body .auth-card:hover {
        box-shadow: var(--shadow-hover, 0 12px 28px rgba(0, 0, 0, .12));
        border-color: #dedede;
    }
    body .stat-card:hover,
    body .menu-card:hover,
    body .order-card:hover,
    body .summary-card:hover,
    body .booking-card-clean:hover {
        translate: 0 -2px;
        box-shadow: var(--shadow-hover, 0 12px 28px rgba(0, 0, 0, .12));
    }
    body .paket-card:hover {
        box-shadow: 0 16px 34px rgba(0, 0, 0, .14);
        border-color: #d5d5d5;
    }
    body .airbnb-card:hover .card-photo-box {
        box-shadow: 0 12px 24px rgba(0, 0, 0, .16);
    }
}

/* ---------- Images & media ---------- */
body .card-photo,
body .thumb,
body .current-photo img,
body .proof-box img,
body .detail-photo,
body #galeri img {
    transition: filter var(--mi-normal) ease,
                scale var(--mi-normal) var(--mi-ease),
                box-shadow var(--mi-normal) ease;
}

body .paket-media {
    transition: filter var(--mi-normal) ease;
}

@media (hover: hover) and (pointer: fine) {
    body .airbnb-card:hover .card-photo,
    body #galeri img:hover {
        filter: saturate(1.08) contrast(1.02);
    }
    body #galeri [style*="grid-template-columns"] > div:hover img {
        scale: 1.06;
    }
    body .thumb:hover,
    body .current-photo img:hover,
    body .proof-box img:hover {
        filter: brightness(1.04) saturate(1.06);
    }
    body .paket-card:hover .paket-media {
        filter: saturate(1.08) brightness(1.03);
    }
}

/* ---------- Icons ---------- */
body .brand-icon,
body .brand-mark,
body .trust-icon,
body .stat-icon,
body .menu-emoji,
body .btn-toggle-sidebar svg {
    transition: scale var(--mi-fast) var(--mi-ease),
                rotate var(--mi-fast) var(--mi-ease),
                box-shadow var(--mi-normal) ease;
}

@media (hover: hover) and (pointer: fine) {
    body .brand:hover .brand-icon,
    body .sidebar-brand:hover .brand-mark {
        rotate: -6deg;
        scale: 1.04;
    }
    body .trust-item:hover .trust-icon,
    body .stat-card:hover .stat-icon,
    body .menu-card:hover .menu-emoji {
        scale: 1.08;
    }
    body .btn-toggle-sidebar:hover svg {
        rotate: -4deg;
    }
}

/* ---------- Links ---------- */
body .footer a,
body .auth-alt a,
body .back-link,
body .proof-file {
    background-image: linear-gradient(currentColor, currentColor);
    background-repeat: no-repeat;
    background-position: 0 100%;
    background-size: 0 1px;
    transition: background-size var(--mi-normal) ease,
                color var(--mi-fast) ease,
                opacity var(--mi-fast) ease;
}

body .nav-item .dot {
    transition: scale var(--mi-fast) var(--mi-ease),
                box-shadow var(--mi-fast) ease;
}

@media (hover: hover) and (pointer: fine) {
    body .footer a:hover,
    body .auth-alt a:hover,
    body .back-link:hover,
    body .proof-file:hover {
        background-size: 100% 1px;
    }
    body .nav-links a:not(.active):hover {
        translate: 0 -1px;
    }
    body .nav-item:hover .dot {
        scale: 1.35;
        box-shadow: 0 0 0 4px rgba(255, 56, 92, .12);
    }
    body .btn,
    body .pill-btn,
    body .btn-clean-search,
    body .btn-detail,
    body .btn-pay-midtrans,
    body .btn-quick-role,
    body .btn-toggle-sidebar,
    body .filter-tab,
    body .period-tab,
    body .pager-link,
    body .mobile-toggle {
        filter: brightness(1.03);
    }
}

/* ---------- Sticky header state ---------- */
body .site-header,
body .topbar {
    transition: box-shadow var(--mi-normal) ease,
                border-color var(--mi-normal) ease;
}
body .site-header.is-scrolled {
    box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
    border-bottom-color: #e0e0e0;
}
body .topbar.is-scrolled {
    box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
    border-bottom-color: #e0e0e0;
}

/* ---------- Animated mobile dropdown ---------- */
@keyframes mi-nav-drop {
    from { opacity: 0; transform: translateY(-8px) scale(.985); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes mi-nav-item {
    from { opacity: 0; transform: translateX(-6px); }
    to   { opacity: 1; transform: translateX(0); }
}
@media (max-width: 960px) {
    body .nav-links.open {
        transform-origin: top center;
        animation: mi-nav-drop .24s var(--mi-ease) both;
    }
    body .nav-links.open li:nth-child(1) a { animation: mi-nav-item .26s var(--mi-ease) .02s both; }
    body .nav-links.open li:nth-child(2) a { animation: mi-nav-item .26s var(--mi-ease) .05s both; }
    body .nav-links.open li:nth-child(3) a { animation: mi-nav-item .26s var(--mi-ease) .08s both; }
    body .nav-links.open li:nth-child(4) a { animation: mi-nav-item .26s var(--mi-ease) .11s both; }
    body .nav-links.open li:nth-child(5) a { animation: mi-nav-item .26s var(--mi-ease) .14s both; }
    body .nav-links.open li:nth-child(6) a { animation: mi-nav-item .26s var(--mi-ease) .17s both; }
}

/* ---------- Tabs ---------- */
body .filter-tab,
body .period-tab {
    transition: color var(--mi-fast) ease,
                background-color var(--mi-fast) ease,
                box-shadow var(--mi-fast) ease,
                scale var(--mi-fast) var(--mi-ease);
}
@media (hover: hover) and (pointer: fine) {
    body .filter-tab:not(.active):hover,
    body .period-tab:not(.active):hover {
        scale: 1.02;
    }
}

/* ---------- Scroll reveal (JS adds .mi-reveal only when safe) ---------- */
.mi-reveal {
    opacity: 0;
    translate: 0 14px;
    transition: opacity .55s ease var(--mi-delay, 0ms),
                translate .55s var(--mi-ease) var(--mi-delay, 0ms);
}
.mi-reveal.is-visible {
    opacity: 1;
    translate: 0 0;
}

/* ---------- Form focus + validation feedback ---------- */
@keyframes mi-input-focus {
    from { filter: brightness(.985); }
    to   { filter: brightness(1); }
}
body .field input:focus,
body .field textarea:focus,
body .field select:focus,
body .clean-col input:focus,
body .clean-col select:focus {
    animation: mi-input-focus .26s ease both;
}
body .field.mi-invalid input,
body .field.mi-invalid textarea,
body .field.mi-invalid select,
body .field.has-error input,
body .field.has-error textarea,
body .field.has-error select {
    border-color: #c13515;
    box-shadow: 0 0 0 3px rgba(193, 53, 21, .12);
}
@keyframes mi-shake {
    0%, 100% { translate: 0 0; }
    25%      { translate: -4px 0; }
    75%      { translate: 4px 0; }
}
.mi-shake { animation: mi-shake .32s ease; }

/* ---------- Flash messages: entrance feedback ---------- */
@keyframes mi-flash-in {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes mi-pop {
    0%   { transform: scale(.4); opacity: 0; }
    60%  { transform: scale(1.15); opacity: 1; }
    100% { transform: scale(1); opacity: 1; }
}
body .flash {
    animation: mi-flash-in .32s var(--mi-ease) both;
}
body .flash > span:first-child {
    display: inline-grid;
    place-items: center;
    animation: mi-pop .42s var(--mi-ease) .08s both;
}

/* ---------- Tooltip (from existing title attributes) ---------- */
.mi-tooltip {
    position: fixed;
    z-index: 3200;
    max-width: min(260px, calc(100vw - 24px));
    padding: 7px 11px;
    border-radius: 9px;
    background: #222222;
    color: #ffffff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.35;
    box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
    pointer-events: none;
    opacity: 0;
    transform: translateY(4px);
    transition: opacity .18s ease, transform .18s var(--mi-ease);
}
.mi-tooltip.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* ---------- Toast feedback API ---------- */
.mi-toast-stack {
    position: fixed;
    top: 18px;
    right: 18px;
    z-index: 3100;
    display: grid;
    gap: 10px;
    width: min(320px, calc(100vw - 36px));
    pointer-events: none;
}
.mi-toast {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    border-radius: 12px;
    background: #222222;
    color: #ffffff;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.4;
    box-shadow: 0 12px 30px rgba(0, 0, 0, .22);
    opacity: 0;
    transform: translateY(-8px) scale(.98);
    transition: opacity .24s ease, transform .24s var(--mi-ease);
    pointer-events: auto;
}
.mi-toast.is-visible { opacity: 1; transform: translateY(0) scale(1); }
.mi-toast--success { background: #047857; }
.mi-toast--error { background: #b91c1c; }
.mi-toast--info { background: #222222; }
.mi-toast__icon {
    display: inline-grid;
    place-items: center;
    width: 20px;
    height: 20px;
    flex: 0 0 20px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .18);
    font-size: 12px;
}
@media (max-width: 640px) {
    .mi-toast-stack {
        top: auto;
        bottom: 16px;
        left: 16px;
        right: 16px;
        width: auto;
    }
}

/* ---------- Generic dropdown / accordion / modal hooks ---------- */
.mi-dropdown { position: relative; }
.mi-dropdown-panel {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(-6px) scale(.98);
    transform-origin: top right;
    transition: opacity .2s ease,
                transform .24s var(--mi-ease),
                visibility .2s ease;
}
.mi-dropdown.is-open > .mi-dropdown-panel,
.mi-dropdown-panel.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0) scale(1);
}

.mi-accordion-panel {
    display: grid;
    grid-template-rows: 0fr;
    opacity: 0;
    transition: grid-template-rows .3s var(--mi-ease), opacity .2s ease;
}
.mi-accordion-panel > * { min-height: 0; overflow: hidden; }
.mi-accordion.is-open > .mi-accordion-panel,
.mi-accordion-panel.is-open {
    grid-template-rows: 1fr;
    opacity: 1;
}

.mi-modal {
    position: fixed;
    inset: 0;
    z-index: 3000;
    display: grid;
    place-items: center;
    padding: 20px;
    background: rgba(17, 17, 17, .46);
    opacity: 0;
    visibility: hidden;
    transition: opacity .22s ease, visibility .22s ease;
}
.mi-modal.is-open { opacity: 1; visibility: visible; }
.mi-modal__dialog {
    width: min(460px, 100%);
    padding: 26px;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 24px 60px rgba(0, 0, 0, .24);
    transform: translateY(14px) scale(.97);
    transition: transform .28s var(--mi-ease);
}
.mi-modal.is-open .mi-modal__dialog { transform: translateY(0) scale(1); }

/* ---------- Reduced motion: keep everything usable & instant ---------- */
@media (prefers-reduced-motion: reduce) {
    html { scroll-padding-top: 0; }
    *,
    *::before,
    *::after {
        animation-duration: .001ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .001ms !important;
        scroll-behavior: auto !important;
    }
    .mi-ripple,
    .mi-tooltip { display: none !important; }
    .mi-reveal { opacity: 1 !important; translate: none !important; }
    body .btn.is-loading::after,
    body button.is-loading::after { animation: none !important; }
}
</style>
