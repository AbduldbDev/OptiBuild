@props(['validation' => true])

@php
    $alerts = collect();

    foreach (['success', 'error', 'warning', 'info'] as $type) {
        if (session()->has($type) && is_scalar(session($type))) {
            $alerts->push(['type' => $type, 'message' => (string) session($type)]);
        }
    }

    if ($validation && $errors->any()) {
        foreach ($errors->all() as $message) {
            $alerts->push(['type' => 'error', 'message' => (string) $message]);
        }
    }

    $alerts = $alerts->unique(fn($a) => $a['type'] . '|' . $a['message'])->values();
@endphp

<div id="floatingAlerts"
    class="fixed bottom-4 right-4 z-100 flex flex-col gap-space-sm w-[calc(100%-2rem)] sm:w-96 pointer-events-none">
</div>

@once
    <script>
        (function() {
            const TYPES = {
                success: {
                    title: 'Success',
                    icon: 'check_circle',
                    iconBox: 'bg-risk-very-low-tint text-risk-very-low',
                    bar: 'bg-risk-very-low',
                    duration: 5000,
                    role: 'status',
                },
                error: {
                    title: 'Something went wrong',
                    icon: 'error',
                    iconBox: 'bg-risk-very-high-tint text-risk-very-high',
                    bar: 'bg-risk-very-high',
                    duration: 7000,
                    role: 'alert',
                },
                warning: {
                    title: 'Heads up',
                    icon: 'warning',
                    iconBox: 'bg-risk-moderate-tint text-risk-moderate',
                    bar: 'bg-risk-moderate',
                    duration: 6000,
                    role: 'alert',
                },
                info: {
                    title: 'Notice',
                    icon: 'info',
                    iconBox: 'bg-primary-tint text-primary-container',
                    bar: 'bg-primary-light',
                    duration: 5000,
                    role: 'status',
                },
            };
            const ALIASES = {
                danger: 'error',
                warn: 'warning'
            };
            const MAX_VISIBLE = 4;

            function el(tag, className, text) {
                const node = document.createElement(tag);
                if (className) node.className = className;
                if (text !== undefined) node.textContent = text;
                return node;
            }

            function container() {
                return document.getElementById('floatingAlerts');
            }

            function dismiss(toast) {
                if (!toast || toast.dataset.closing) return;
                toast.dataset.closing = '1';
                toast.classList.add('translate-x-8', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }

            window.hideFloatingAlert = function() {
                const box = container();
                if (box)[...box.children].forEach(dismiss);
            };

            window.showFloatingAlert = function(message, type = 'success', duration) {
                const box = container();
                if (!box || !message) return;

                type = ALIASES[type] || type;
                const cfg = TYPES[type] || TYPES.info;
                const total = duration || cfg.duration;

                const dup = [...box.children].some(t => !t.dataset.closing && t.dataset.key === type + '|' +
                    message);
                if (dup) return;

                const open = [...box.children].filter(t => !t.dataset.closing);
                while (open.length >= MAX_VISIBLE) dismiss(open.shift());

                const toast = el('div',
                    'pointer-events-auto relative overflow-hidden flex items-start gap-space-sm p-space-sm pr-2 ' +
                    'rounded-[14px] bg-surface border border-border shadow-[0_8px_30px_rgba(23,69,121,0.12)] ' +
                    'transition-all duration-300 ease-out motion-reduce:transition-none translate-x-8 opacity-0'
                );
                toast.setAttribute('role', cfg.role);
                toast.dataset.key = type + '|' + message;

                const iconBox = el('span', 'shrink-0 w-9 h-9 rounded-full flex items-center justify-center ' + cfg
                    .iconBox);
                iconBox.append(el('span', 'material-symbols-outlined text-[20px]', cfg.icon));

                const body = el('div', 'flex-1 min-w-0 pt-0.5');
                body.append(
                    el('p', 'font-label-md text-[13px] text-text-primary font-semibold', cfg.title),
                    el('p', 'font-body-md text-[13px] text-text-secondary break-words mt-0.5', message)
                );

                const close = el('button',
                    'shrink-0 w-8 h-8 inline-flex items-center justify-center rounded-full text-text-muted hover:text-text-primary hover:bg-surface-container transition-colors'
                );
                close.type = 'button';
                close.setAttribute('aria-label', 'Dismiss notification');
                close.append(el('span', 'material-symbols-outlined text-[18px]', 'close'));
                close.addEventListener('click', () => dismiss(toast));

                const bar = el('div', 'absolute left-0 bottom-0 h-0.5 w-full origin-left ' + cfg.bar);
                bar.style.transform = 'scaleX(1)';

                toast.append(iconBox, body, close, bar);
                box.append(toast);

                let remaining = total,
                    startedAt = 0,
                    timer = 0;

                function start() {
                    startedAt = performance.now();
                    bar.style.transition = 'transform ' + remaining + 'ms linear';
                    bar.style.transform = 'scaleX(0)';
                    timer = setTimeout(() => dismiss(toast), remaining);
                }

                function pause() {
                    clearTimeout(timer);
                    remaining = Math.max(0, remaining - (performance.now() - startedAt));
                    const ratio = bar.getBoundingClientRect().width / (toast.offsetWidth || 1);
                    bar.style.transition = 'none';
                    bar.style.transform = 'scaleX(' + ratio + ')';
                }

                toast.addEventListener('mouseenter', pause);
                toast.addEventListener('mouseleave', () => {
                    void bar.offsetWidth;
                    start();
                });

                requestAnimationFrame(() => {
                    toast.classList.remove('translate-x-8', 'opacity-0');
                    requestAnimationFrame(start);
                });
            };

            const queue = @js($alerts);

            function flush() {
                queue.forEach(a => window.showFloatingAlert(a.message, a.type));
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', flush);
            } else {
                flush();
            }
        })
        ();
    </script>
@endonce
