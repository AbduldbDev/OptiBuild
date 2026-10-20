@props([
    'action',
    'name' => null,
    'title' => 'Delete this record?',
    'message' => null,
    'confirmText' => 'Delete',
    'cancelText' => 'Cancel',
    'method' => 'DELETE',
    'label' => 'Delete',
])

<form method="POST" action="{{ $action }}" class="inline-flex">
    @csrf
    @method($method)

    <button type="button" data-delete-trigger data-title="{{ $title }}" data-name="{{ $name }}"
        data-message="{{ $message }}" data-confirm="{{ $confirmText }}" data-cancel="{{ $cancelText }}"
        title="{{ $label }}" aria-label="{{ $label }}{{ $name ? ' ' . $name : '' }}" aria-haspopup="dialog"
        {{ $attributes->class([
            'w-8 h-8 inline-flex cursor-pointer  items-center justify-center rounded-full bg-surface hover:bg-risk-very-high-tint text-risk-very-high shadow-sm transition-colors' => $slot->isEmpty(),
        ]) }}>
        @if ($slot->isEmpty())
            <i class="fa-solid fa-trash text-[13px]" aria-hidden="true"></i>
        @else
            {{ $slot }}
        @endif
    </button>
</form>

@once
    <template id="delete-confirm-template">
        <dialog aria-labelledby="dc-title" aria-describedby="dc-message"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-[20px] border border-border bg-surface p-0 text-text-primary shadow-[0_20px_60px_rgba(23,69,121,0.25)] backdrop:bg-black/40 backdrop:backdrop-blur-sm">
            <div class="p-space-lg flex flex-col gap-space-md">
                <div class="flex items-start gap-space-sm">
                    <span
                        class="shrink-0 w-11 h-11 rounded-full bg-risk-very-high-tint text-risk-very-high flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">delete_forever</span>
                    </span>
                    <div class="flex flex-col gap-1 min-w-0">
                        <h2 id="dc-title" data-dc-title class="font-headline-md text-lg text-text-primary font-bold"></h2>
                        <p id="dc-message" data-dc-message
                            class="font-body-md text-[13px] text-text-secondary wrap-break-word">
                        </p>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-space-sm">
                    <button type="button" data-dc-cancel autofocus
                        class="h-10 px-space-lg cursor-pointer rounded-full bg-surface-container hover:bg-surface-container-high text-text-secondary font-label-md text-[13px] transition-colors"></button>
                    <button type="button" data-dc-confirm
                        class="h-10 px-space-lg cursor-pointer  rounded-full bg-risk-very-high text-white font-label-md text-[13px] shadow-md hover:opacity-90 transition disabled:opacity-60 disabled:cursor-not-allowed"></button>
                </div>
            </div>
        </dialog>
    </template>

    <script>
        (function() {
            let dialog = null;
            let pendingForm = null;

            function ensureDialog() {
                if (dialog) return dialog;

                const tpl = document.getElementById('delete-confirm-template');
                dialog = tpl.content.firstElementChild.cloneNode(true);
                document.body.appendChild(dialog);

                const cancel = dialog.querySelector('[data-dc-cancel]');
                const confirm = dialog.querySelector('[data-dc-confirm]');

                cancel.addEventListener('click', () => dialog.close());

                // Click on the backdrop (the <dialog> itself, outside the padded box) closes it.
                dialog.addEventListener('click', e => {
                    if (e.target === dialog) dialog.close();
                });

                confirm.addEventListener('click', () => {
                    if (!pendingForm) return;
                    confirm.disabled = true; // no double submits
                    confirm.textContent = 'Deleting…';
                    pendingForm.submit();
                });

                dialog.addEventListener('close', () => {
                    document.body.classList.remove('overflow-hidden');
                    confirm.disabled = false;
                    pendingForm = null;
                });

                return dialog;
            }

            function open(trigger) {
                const d = ensureDialog();
                pendingForm = trigger.closest('form');

                const data = trigger.dataset;
                d.querySelector('[data-dc-title]').textContent = data.title;
                d.querySelector('[data-dc-cancel]').textContent = data.cancel;
                d.querySelector('[data-dc-confirm]').textContent = data.confirm;

                // Built with text nodes, so item names can never inject HTML.
                const msg = d.querySelector('[data-dc-message]');
                msg.replaceChildren();
                if (data.message) {
                    msg.textContent = data.message;
                } else {
                    const strong = document.createElement('strong');
                    strong.className = 'text-text-primary font-semibold';
                    strong.textContent = data.name || 'this record';
                    msg.append('You are about to delete ', strong, '. This action cannot be undone.');
                }

                document.body.classList.add('overflow-hidden');
                d.showModal();
            }

            // Delegated, so it works for rows that were re-sorted or filtered by the table script.
            document.addEventListener('click', e => {
                const trigger = e.target.closest('[data-delete-trigger]');
                if (!trigger) return;
                e.preventDefault();
                open(trigger);
            });
        })
        ();
    </script>
@endonce
