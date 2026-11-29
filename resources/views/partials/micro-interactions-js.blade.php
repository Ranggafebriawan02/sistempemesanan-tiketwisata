<script>
(function () {
    'use strict';

    if (window.__PSJ_MICRO_INTERACTIONS__) return;
    window.__PSJ_MICRO_INTERACTIONS__ = true;

    var reduceQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
    var reduced = !!reduceQuery.matches;
    var finePointer = !reduced && !!window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    function ready(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn, { once: true });
        } else {
            fn();
        }
    }

    function closest(node, selector) {
        return node && node instanceof Element ? node.closest(selector) : null;
    }

    function shake(el) {
        if (!el || reduced) return;
        el.classList.remove('mi-shake');
        void el.offsetWidth;
        el.classList.add('mi-shake');
        window.setTimeout(function () { el.classList.remove('mi-shake'); }, 360);
    }

    var toastStack = null;
    function showToast(message, type) {
        if (!message) return;
        if (!toastStack || !toastStack.isConnected) {
            toastStack = document.createElement('div');
            toastStack.className = 'mi-toast-stack';
            toastStack.setAttribute('aria-live', 'polite');
            document.body.appendChild(toastStack);
        }

        var kind = type || 'info';
        var toast = document.createElement('div');
        toast.className = 'mi-toast mi-toast--' + kind;

        var icon = document.createElement('span');
        icon.className = 'mi-toast__icon';
        icon.textContent = kind === 'success' ? '✓' : (kind === 'error' ? '!' : 'i');

        var text = document.createElement('span');
        text.textContent = message;

        toast.appendChild(icon);
        toast.appendChild(text);
        toastStack.appendChild(toast);

        window.requestAnimationFrame(function () { toast.classList.add('is-visible'); });
        window.setTimeout(function () {
            toast.classList.remove('is-visible');
            window.setTimeout(function () { toast.remove(); }, 260);
        }, 3200);
    }

    var lastValidationToast = 0;
    function validationToast() {
        var now = Date.now();
        if (now - lastValidationToast < 1600) return;
        lastValidationToast = now;
        showToast('Periksa kembali kolom yang ditandai.', 'error');
    }

    /* Sticky header shadow state */
    function initStickyHeaders() {
        var headers = document.querySelectorAll('.site-header, .topbar');
        if (!headers.length) return;

        function update() {
            var y = window.scrollY || document.documentElement.scrollTop || 0;
            for (var i = 0; i < headers.length; i++) {
                headers[i].classList.toggle('is-scrolled', y > 8);
            }
        }
        update();
        window.addEventListener('scroll', update, { passive: true });
        if (window.lenis && typeof window.lenis.on === 'function') {
            window.lenis.on('scroll', update);
        }
    }

    /* Smooth in-page anchors, integrated with Lenis when available */
    function initSmoothAnchors() {
        function headerOffset() {
            var header = document.querySelector('.site-header, .topbar');
            return header ? Math.min(header.getBoundingClientRect().height + 12, 96) : 0;
        }

        function scrollToElement(target) {
            if (window.lenis && typeof window.lenis.scrollTo === 'function') {
                window.lenis.scrollTo(target, { offset: -headerOffset(), duration: reduced ? 0 : 1.1 });
                return;
            }
            var top = target.getBoundingClientRect().top + window.scrollY - headerOffset();
            window.scrollTo({ top: Math.max(top, 0), behavior: reduced ? 'auto' : 'smooth' });
        }

        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

            var link = closest(e.target, 'a[href]');
            if (!link || link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-no-smooth')) return;

            var url;
            try { url = new URL(link.getAttribute('href'), window.location.href); } catch (err) { return; }

            if (url.origin !== window.location.origin ||
                url.pathname !== window.location.pathname ||
                url.search !== window.location.search ||
                !url.hash || url.hash === '#') return;

            var id;
            try { id = decodeURIComponent(url.hash.slice(1)); } catch (err) { id = url.hash.slice(1); }
            var target = id ? document.getElementById(id) : null;
            if (!target) return;

            e.preventDefault();
            scrollToElement(target);
            if (window.location.hash !== url.hash) {
                window.history.pushState(null, '', url.hash);
            }
        });
    }

    /* Mobile nav accessibility + outside click */
    function initMobileNav() {
        var toggle = document.getElementById('mobileToggle');
        var nav = document.getElementById('navLinks');
        if (!toggle || !nav) return;

        toggle.setAttribute('aria-controls', 'navLinks');
        function sync() {
            toggle.setAttribute('aria-expanded', nav.classList.contains('open') ? 'true' : 'false');
        }
        sync();

        toggle.addEventListener('click', function () { window.requestAnimationFrame(sync); });
        document.addEventListener('click', function (e) {
            if (!nav.classList.contains('open')) return;
            if (toggle.contains(e.target) || nav.contains(e.target)) return;
            nav.classList.remove('open');
            sync();
        });
    }

    /* Ripple + press feedback */
    var rippleSelector = [
        'button:not([disabled])',
        '.btn', '.pill-btn', '.btn-clean-search', '.btn-detail',
        '.btn-pay-midtrans', '.btn-quick-role', '.btn-toggle-sidebar',
        '.filter-tab', '.period-tab', '.pager-link', '.mobile-toggle',
        '[data-mi-ripple]'
    ].join(',');

    function initRipple() {
        document.addEventListener('pointerdown', function (e) {
            if (reduced || e.button !== 0) return;
            var el = closest(e.target, rippleSelector);
            if (!el || el.id === 'pay-button' || el.closest('[data-mi-no-ripple], .no-print')) return;
            if (el.matches('input, select, textarea')) return;

            var rect = el.getBoundingClientRect();
            if (!rect.width || !rect.height) return;

            var size = Math.max(rect.width, rect.height) * 1.8;
            if (size > 240) size = 240;

            var dark = false;
            var bg = window.getComputedStyle(el).backgroundColor || '';
            var rgb = bg.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*([\d.]+))?/);
            if (rgb) {
                var alpha = rgb[4] === undefined ? 1 : Number(rgb[4]);
                if (alpha > 0.1) {
                    var luma = 0.299 * Number(rgb[1]) + 0.587 * Number(rgb[2]) + 0.114 * Number(rgb[3]);
                    dark = luma < 150;
                }
            }
            if (el.classList.contains('btn-primary') || el.classList.contains('btn-detail') ||
                el.classList.contains('btn-clean-search') || el.classList.contains('btn-pay-midtrans')) {
                dark = true;
            }

            var ink = document.createElement('span');
            ink.className = 'mi-ripple' + (dark ? ' is-dark' : '');
            ink.style.width = size + 'px';
            ink.style.height = size + 'px';
            ink.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ink.style.top = (e.clientY - rect.top - size / 2) + 'px';
            el.appendChild(ink);
            window.requestAnimationFrame(function () { ink.classList.add('is-active'); });
            window.setTimeout(function () { ink.remove(); }, 620);

            el.classList.add('is-pressed');
            function release() {
                el.classList.remove('is-pressed');
                document.removeEventListener('pointerup', release);
                document.removeEventListener('pointercancel', release);
            }
            document.addEventListener('pointerup', release);
            document.addEventListener('pointercancel', release);
            window.setTimeout(release, 320);
        });
    }

    /* Subtle magnetic pull on primary actions (desktop only) */
    function initMagnetic() {
        if (!finePointer || reduced) return;
        var selector = '.btn-primary, .btn-clean-search, [data-mi-magnetic]';
        var active = null;

        function reset(el) {
            if (el) el.style.translate = '';
        }

        document.addEventListener('pointermove', function (e) {
            var el = closest(e.target, selector);
            if (el !== active) {
                reset(active);
                active = el;
            }
            if (!el) return;

            var r = el.getBoundingClientRect();
            var x = (e.clientX - (r.left + r.width / 2)) * 0.12;
            var y = (e.clientY - (r.top + r.height / 2)) * 0.12;
            x = Math.max(-5, Math.min(5, x));
            y = Math.max(-4, Math.min(4, y));
            el.style.translate = x.toFixed(1) + 'px ' + y.toFixed(1) + 'px';
        }, { passive: true });

        document.addEventListener('pointerout', function (e) {
            if (!e.relatedTarget) { reset(active); active = null; }
        });
        window.addEventListener('blur', function () { reset(active); active = null; });
    }

    /* Scroll reveal — class is added only when the observer is usable */
    function initReveal() {
        if (reduced || !('IntersectionObserver' in window)) return;
        var selector = [
            '.airbnb-card', '.paket-card', '.stat-card', '.menu-card',
            '.trust-item', '.empty-state', '.order-card', '.summary-card',
            '.booking-card-clean', '#galeri [style*="grid-template-columns"] > div'
        ].join(',');

        var nodes = Array.prototype.slice.call(document.querySelectorAll(selector));
        if (!nodes.length) return;

        nodes.forEach(function (node) {
            if (node.classList.contains('mi-reveal')) return;
            var index = node.parentNode ? Array.prototype.indexOf.call(node.parentNode.children, node) : 0;
            node.style.setProperty('--mi-delay', Math.min(index, 5) * 45 + 'ms');
            node.classList.add('mi-reveal');
        });

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

        nodes.forEach(function (node) { io.observe(node); });
    }

    /* Tooltips built from existing title attributes (no markup changes) */
    function initTooltips() {
        if (!finePointer || reduced) return;
        var tip = null;

        function targetOf(node) {
            var el = closest(node, '[data-mi-tooltip], [title]');
            if (!el || el.closest('[data-mi-no-tooltip], .no-print')) return null;
            if (el.hasAttribute('title')) {
                var value = (el.getAttribute('title') || '').trim();
                if (!value) return null;
                el.setAttribute('data-mi-tooltip', value);
                el.removeAttribute('title');
            }
            return el;
        }

        function hide() {
            if (!tip) return;
            var old = tip;
            tip = null;
            old.classList.remove('is-visible');
            window.setTimeout(function () { old.remove(); }, 200);
        }

        function show(el) {
            var text = el.getAttribute('data-mi-tooltip');
            if (!text || (tip && tip.owner === el)) return;
            hide();

            var node = document.createElement('div');
            node.className = 'mi-tooltip';
            node.textContent = text;
            node.owner = el;
            document.body.appendChild(node);

            var r = el.getBoundingClientRect();
            var w = node.offsetWidth;
            var h = node.offsetHeight;
            var left = r.left + r.width / 2 - w / 2;
            var top = r.top - h - 8;
            if (top < 8) top = r.bottom + 8;

            node.style.left = Math.max(8, Math.min(left, window.innerWidth - w - 8)) + 'px';
            node.style.top = Math.max(8, Math.min(top, window.innerHeight - h - 8)) + 'px';
            tip = node;
            window.requestAnimationFrame(function () { if (tip === node) node.classList.add('is-visible'); });
        }

        document.addEventListener('pointerover', function (e) {
            var el = targetOf(e.target);
            if (el) show(el);
        });
        document.addEventListener('pointerout', function (e) {
            var el = closest(e.target, '[data-mi-tooltip]');
            if (!el) return;
            if (e.relatedTarget && el.contains(e.relatedTarget)) return;
            hide();
        });
        document.addEventListener('focusin', function (e) {
            var el = targetOf(e.target);
            if (el) show(el);
        });
        document.addEventListener('focusout', hide);
        window.addEventListener('scroll', hide, { passive: true });
    }

    /* Generic dropdown with data attributes */
    function closeDropdowns(except) {
        var boxes = document.querySelectorAll('[data-mi-dropdown].is-open');
        for (var i = 0; i < boxes.length; i++) {
            if (boxes[i] === except) continue;
            boxes[i].classList.remove('is-open');
            var trigger = boxes[i].querySelector('[data-mi-dropdown-toggle]');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
    }

    function initDropdowns() {
        document.addEventListener('click', function (e) {
            var trigger = closest(e.target, '[data-mi-dropdown-toggle]');
            if (trigger) {
                e.preventDefault();
                var box = trigger.closest('[data-mi-dropdown]');
                if (!box) return;
                var willOpen = !box.classList.contains('is-open');
                closeDropdowns(box);
                box.classList.toggle('is-open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                return;
            }
            if (!closest(e.target, '[data-mi-dropdown]')) closeDropdowns(null);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDropdowns(null);
        });
    }

    /* Generic accordion with data attributes */
    function initAccordions() {
        document.addEventListener('click', function (e) {
            var trigger = closest(e.target, '[data-mi-accordion-toggle]');
            if (!trigger) return;
            e.preventDefault();

            var item = trigger.closest('[data-mi-accordion]');
            if (!item) return;
            var willOpen = !item.classList.contains('is-open');

            if (!item.closest('[data-mi-accordion-multiple]')) {
                var siblings = item.parentNode ? item.parentNode.querySelectorAll('[data-mi-accordion].is-open') : [];
                for (var i = 0; i < siblings.length; i++) {
                    if (siblings[i] === item) continue;
                    siblings[i].classList.remove('is-open');
                    var other = siblings[i].querySelector('[data-mi-accordion-toggle]');
                    if (other) other.setAttribute('aria-expanded', 'false');
                }
            }

            item.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
    }

    /* Generic modal with data attributes */
    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    function initModals() {
        document.addEventListener('click', function (e) {
            var opener = closest(e.target, '[data-mi-modal-open]');
            if (opener) {
                e.preventDefault();
                var selector = opener.getAttribute('data-mi-modal-open');
                var modal = (selector && selector.charAt(0) !== '[' && selector !== 'true')
                    ? document.querySelector(selector)
                    : opener.closest('.mi-modal');
                if (modal) {
                    modal.classList.add('is-open');
                    modal.setAttribute('aria-hidden', 'false');
                    var focusable = modal.querySelector('[autofocus], button, a[href], input, select, textarea');
                    if (focusable) focusable.focus();
                }
                return;
            }

            var closer = closest(e.target, '[data-mi-modal-close]');
            if (closer) {
                e.preventDefault();
                closeModal(closer.closest('.mi-modal'));
                return;
            }

            if (e.target && e.target.classList && e.target.classList.contains('mi-modal')) {
                closeModal(e.target);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal(document.querySelector('.mi-modal.is-open'));
        });
    }

    /* Form loading, validation and error feedback */
    function clearLoading() {
        var busy = document.querySelectorAll('.is-loading[aria-busy="true"]');
        for (var i = 0; i < busy.length; i++) {
            busy[i].classList.remove('is-loading');
            busy[i].removeAttribute('aria-busy');
        }
    }

    function initFormFeedback() {
        document.addEventListener('submit', function (e) {
            if (e.defaultPrevented) return;
            var form = e.target;
            if (!form || form.nodeName !== 'FORM') return;

            var submit = form.querySelector('button[type="submit"], input[type="submit"]');
            if (submit && !submit.disabled) {
                submit.classList.add('is-loading');
                submit.setAttribute('aria-busy', 'true');
            }

            var invalid = form.querySelectorAll('.field.has-error, .field.mi-invalid');
            for (var i = 0; i < invalid.length; i++) shake(invalid[i]);
        });

        document.addEventListener('invalid', function (e) {
            var field = closest(e.target, '.field');
            if (field) field.classList.add('mi-invalid');
            validationToast();
        }, true);

        window.addEventListener('pageshow', clearLoading);
        window.setTimeout(clearLoading, 12000);
    }

    function initErrorStates() {
        var fields = document.querySelectorAll('.field');
        for (var i = 0; i < fields.length; i++) {
            var error = fields[i].querySelector('.error');
            if (error && (error.textContent || '').trim()) fields[i].classList.add('has-error');
        }
    }

    ready(function () {
        initStickyHeaders();
        initSmoothAnchors();
        initMobileNav();
        initRipple();
        initMagnetic();
        initReveal();
        initTooltips();
        initDropdowns();
        initAccordions();
        initModals();
        initFormFeedback();
        initErrorStates();

        window.MiFX = {
            toast: showToast,
            openModal: function (modal) {
                if (!modal) return;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            },
            closeModal: closeModal,
            reveal: initReveal
        };
    });
})();
</script>
