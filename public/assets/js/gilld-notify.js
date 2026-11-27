/**
 * GILLD Atelier — Editorial Luxury Notification & Confirmation System
 * Self-injects bespoke Obsidian & Burnished Gilt notifications + modal confirmations,
 * replacing all native browser alert() / confirm() dialogs.
 */

window.GilldNotify = (function() {
    let styleInjected = false;
    let stackEl = null;
    let modalBackdropEl = null;

    function injectStyles() {
        if (styleInjected) return;
        styleInjected = true;

        const css = `
            #gilld-toast-stack {
                position: fixed;
                bottom: 24px;
                right: 24px;
                z-index: 9999;
                display: flex;
                flex-direction: column;
                gap: 12px;
                max-width: 390px;
                width: calc(100vw - 32px);
                pointer-events: none;
            }
            .gilld-toast {
                pointer-events: auto;
                position: relative;
                overflow: hidden;
                background: rgba(14, 13, 12, 0.94);
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
                color: #FAF8F5;
                border: 1px solid rgba(197, 168, 128, 0.25);
                border-left: 3px solid #C5A880;
                box-shadow: 0 22px 48px rgba(0, 0, 0, 0.42), 0 0 0 1px rgba(255, 255, 255, 0.04) inset;
                padding: 16px 18px 18px 18px;
                display: flex;
                align-items: flex-start;
                gap: 14px;
                opacity: 0;
                transform: translateY(14px) scale(0.98);
                transition: opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1), transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .gilld-toast.is-visible {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            .gilld-toast.is-leaving {
                opacity: 0;
                transform: translateY(8px) scale(0.98);
            }
            .gilld-toast--error {
                border-left-color: #9E2A35;
                border-color: rgba(158, 42, 53, 0.42);
            }
            .gilld-toast--info {
                border-left-color: #DFE3E6;
                border-color: rgba(223, 227, 230, 0.28);
            }
            .gilld-toast-icon {
                flex-shrink: 0;
                width: 28px;
                height: 28px;
                border: 1px solid rgba(197, 168, 128, 0.35);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #C5A880;
                margin-top: 2px;
            }
            .gilld-toast--error .gilld-toast-icon {
                border-color: rgba(158, 42, 53, 0.55);
                color: #E07A84;
            }
            .gilld-toast--info .gilld-toast-icon {
                border-color: rgba(223, 227, 230, 0.35);
                color: #DFE3E6;
            }
            .gilld-toast-body {
                flex: 1;
                min-width: 0;
            }
            .gilld-toast-kicker {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 9px;
                letter-spacing: 0.24em;
                text-transform: uppercase;
                color: #C5A880;
                margin-bottom: 2px;
            }
            .gilld-toast--error .gilld-toast-kicker {
                color: #E07A84;
            }
            .gilld-toast-title {
                font-family: 'Italiana', 'Prata', serif;
                font-size: 19px;
                line-height: 1.15;
                color: #FAF8F5;
                letter-spacing: 0.03em;
            }
            .gilld-toast-msg {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 12px;
                line-height: 1.48;
                color: rgba(250, 248, 245, 0.72);
                margin-top: 4px;
                font-weight: 300;
            }
            .gilld-toast-action {
                margin-top: 10px;
                display: inline-block;
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 10px;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: #0E0D0C;
                background: #C5A880;
                padding: 6px 12px;
                font-weight: 600;
                cursor: pointer;
                border: none;
                transition: background 0.2s;
            }
            .gilld-toast-action:hover {
                background: #D9BC94;
            }
            .gilld-toast-close {
                background: none;
                border: none;
                color: rgba(250, 248, 245, 0.45);
                font-size: 18px;
                line-height: 1;
                cursor: pointer;
                padding: 0 2px;
                transition: color 0.2s;
            }
            .gilld-toast-close:hover {
                color: #FAF8F5;
            }
            .gilld-toast-bar {
                position: absolute;
                left: 0;
                bottom: 0;
                height: 2px;
                width: 100%;
                background: linear-gradient(90deg, #C5A880, #E5CEA9);
                transform-origin: left center;
            }
            .gilld-toast--error .gilld-toast-bar {
                background: linear-gradient(90deg, #9E2A35, #E07A84);
            }
            @keyframes gilldCountdown {
                from { transform: scaleX(1); }
                to { transform: scaleX(0); }
            }

            /* Editorial Confirmation Dialog */
            #gilld-confirm-backdrop {
                position: fixed;
                inset: 0;
                z-index: 10000;
                background: rgba(14, 13, 12, 0.72);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                display: none;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            #gilld-confirm-backdrop.is-open {
                display: flex;
            }
            .gilld-confirm-card {
                background: #141312;
                color: #FAF8F5;
                border: 1px solid rgba(197, 168, 128, 0.35);
                max-width: 440px;
                width: 100%;
                padding: 28px;
                box-shadow: 0 32px 64px rgba(0, 0, 0, 0.55);
            }
        `;

        const style = document.createElement('style');
        style.id = 'gilld-notify-styles';
        style.textContent = css;
        document.head.appendChild(style);
    }

    function ensureStack() {
        injectStyles();
        if (!stackEl || !document.body.contains(stackEl)) {
            stackEl = document.getElementById('gilld-toast-stack');
            if (!stackEl) {
                stackEl = document.createElement('div');
                stackEl.id = 'gilld-toast-stack';
                document.body.appendChild(stackEl);
            }
        }
        return stackEl;
    }

    function iconSvg(type) {
        if (type === 'error') {
            return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>';
        }
        if (type === 'info') {
            return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 16v-4m0-4h.01"/></svg>';
        }
        return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>';
    }

    function toast(optsOrMsg, typeArg = 'success') {
        const opts = typeof optsOrMsg === 'string'
            ? { title: 'GILLD Atelier', message: optsOrMsg, type: typeArg }
            : Object.assign({ title: 'GILLD Atelier', message: '', type: 'success', duration: 4200 }, optsOrMsg || {});

        const stack = ensureStack();
        const el = document.createElement('div');
        const typeCls = opts.type === 'error' ? 'gilld-toast--error' : (opts.type === 'info' ? 'gilld-toast--info' : 'gilld-toast--success');
        el.className = `gilld-toast ${typeCls}`;

        const kickerText = opts.kicker || (opts.type === 'error' ? 'Atelier Notice' : (opts.type === 'info' ? 'GILLD Dispatch' : 'Maison GILLD'));
        const actionHtml = opts.actionLabel
            ? `<button type="button" class="gilld-toast-action">${opts.actionLabel}</button>`
            : '';

        el.innerHTML = `
            <div class="gilld-toast-icon">${iconSvg(opts.type)}</div>
            <div class="gilld-toast-body">
                <div class="gilld-toast-kicker">${kickerText}</div>
                <div class="gilld-toast-title">${opts.title || ''}</div>
                ${opts.message ? `<div class="gilld-toast-msg">${opts.message}</div>` : ''}
                ${actionHtml}
            </div>
            <button type="button" class="gilld-toast-close" aria-label="Dismiss">&times;</button>
            <div class="gilld-toast-bar"></div>
        `;

        stack.appendChild(el);
        requestAnimationFrame(() => el.classList.add('is-visible'));

        const bar = el.querySelector('.gilld-toast-bar');
        const duration = Number(opts.duration || 4200);
        if (bar && duration > 0) {
            bar.style.animation = `gilldCountdown ${duration}ms linear forwards`;
        }

        let remaining = duration;
        let startedAt = Date.now();
        let timerId = null;
        let dismissed = false;

        function dismiss() {
            if (dismissed) return;
            dismissed = true;
            if (timerId) clearTimeout(timerId);
            el.classList.remove('is-visible');
            el.classList.add('is-leaving');
            setTimeout(() => {
                if (el.parentNode) el.parentNode.removeChild(el);
            }, 280);
        }

        function schedule(ms) {
            if (ms <= 0) return;
            startedAt = Date.now();
            timerId = setTimeout(dismiss, ms);
        }

        el.addEventListener('mouseenter', () => {
            if (timerId) clearTimeout(timerId);
            remaining = Math.max(400, remaining - (Date.now() - startedAt));
            if (bar) bar.style.animationPlayState = 'paused';
        });

        el.addEventListener('mouseleave', () => {
            if (bar) bar.style.animationPlayState = 'running';
            schedule(remaining);
        });

        el.querySelector('.gilld-toast-close').addEventListener('click', dismiss);

        const actionBtn = el.querySelector('.gilld-toast-action');
        if (actionBtn) {
            actionBtn.addEventListener('click', () => {
                if (typeof opts.onAction === 'function') opts.onAction();
                dismiss();
            });
        }

        schedule(duration);
        return dismiss;
    }

    function confirm(opts = {}) {
        injectStyles();
        const cfg = Object.assign({
            title: 'Confirm Atelier Action',
            message: 'Please confirm you wish to proceed.',
            confirmLabel: 'Confirm',
            cancelLabel: 'Cancel',
            danger: false
        }, opts);

        if (!modalBackdropEl || !document.body.contains(modalBackdropEl)) {
            modalBackdropEl = document.createElement('div');
            modalBackdropEl.id = 'gilld-confirm-backdrop';
            document.body.appendChild(modalBackdropEl);
        }

        return new Promise((resolve) => {
            const confirmBg = cfg.danger ? '#9E2A35' : '#C5A880';
            const confirmText = cfg.danger ? '#FAF8F5' : '#0E0D0C';

            modalBackdropEl.innerHTML = `
                <div class="gilld-confirm-card">
                    <div style="font-size:10px;letter-spacing:0.25em;text-transform:uppercase;color:#C5A880;margin-bottom:6px;">
                        GILLD Atelier Confirmation
                    </div>
                    <h3 style="font-family:'Italiana','Prata',serif;font-size:26px;line-height:1.15;margin:0;color:#FAF8F5;">
                        ${cfg.title}
                    </h3>
                    <p style="font-size:13px;line-height:1.6;color:rgba(250,248,245,0.72);margin:12px 0 24px 0;font-weight:300;">
                        ${cfg.message}
                    </p>
                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" id="gilld-confirm-cancel" style="padding:10px 18px;border:1px solid rgba(255,255,255,0.2);background:transparent;color:#FAF8F5;font-size:11px;letter-spacing:0.18em;text-transform:uppercase;cursor:pointer;">
                            ${cfg.cancelLabel}
                        </button>
                        <button type="button" id="gilld-confirm-ok" style="padding:10px 20px;border:none;background:${confirmBg};color:${confirmText};font-size:11px;letter-spacing:0.18em;text-transform:uppercase;font-weight:600;cursor:pointer;">
                            ${cfg.confirmLabel}
                        </button>
                    </div>
                </div>
            `;

            modalBackdropEl.classList.add('is-open');

            function cleanup(result) {
                modalBackdropEl.classList.remove('is-open');
                document.removeEventListener('keydown', onKey);
                resolve(result);
            }

            function onKey(e) {
                if (e.key === 'Escape') cleanup(false);
            }

            document.addEventListener('keydown', onKey);
            modalBackdropEl.querySelector('#gilld-confirm-cancel').addEventListener('click', () => cleanup(false));
            modalBackdropEl.querySelector('#gilld-confirm-ok').addEventListener('click', () => cleanup(true));
            modalBackdropEl.addEventListener('click', (e) => {
                if (e.target === modalBackdropEl) cleanup(false);
            }, { once: true });
        });
    }

    return { toast, confirm };
})();
