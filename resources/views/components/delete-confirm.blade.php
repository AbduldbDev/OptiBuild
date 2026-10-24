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
                        <h2 id="dc-title" data-dc-title class="font-headline-md text-lg text-text-primary font-bold">
                        </h2>
                        <p id="dc-message" data-dc-message
                            class="font-body-md text-[13px] text-text-secondary wrap-break-word"></p>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-space-sm">
                    <button type="button" data-dc-cancel autofocus
                        class="h-10 px-space-lg cursor-pointer rounded-full bg-surface-container hover:bg-surface-container-high text-text-secondary font-label-md text-[13px] transition-colors">Cancel</button>
                    <button type="button" data-dc-confirm
                        class="h-10 px-space-lg cursor-pointer rounded-full bg-risk-very-high text-white font-label-md text-[13px] shadow-md hover:opacity-90 transition disabled:opacity-60 disabled:cursor-not-allowed">Delete</button>
                </div>
            </div>
        </dialog>
    </template>

    <script>
        (function() {
            if (window.__deleteConfirmReady) return;
            window.__deleteConfirmReady = true;

            var DEFAULTS = {
                title: 'Delete this item?',
                message: 'This action cannot be undone.',
                confirm: 'Delete',
                cancel: 'Cancel',
                loading: 'Deleting...'
            };

            function confirmDelete(opts) {
                var given = opts || {};
                opts = Object.assign({}, DEFAULTS);

                Object.keys(DEFAULTS).forEach(function(k) {
                    if (given[k] !== undefined && given[k] !== '') opts[k] = given[k];
                });

                return new Promise(function(resolve) {
                    var tpl = document.getElementById('delete-confirm-template');
                    var dialog = tpl.content.firstElementChild.cloneNode(true);

                    dialog.querySelector('[data-dc-title]').textContent = opts.title;
                    dialog.querySelector('[data-dc-message]').textContent = opts.message;

                    var cancelBtn = dialog.querySelector('[data-dc-cancel]');
                    var confirmBtn = dialog.querySelector('[data-dc-confirm]');
                    cancelBtn.textContent = opts.cancel;
                    confirmBtn.textContent = opts.confirm;

                    var result = false;

                    confirmBtn.addEventListener('click', function() {
                        result = true;
                        dialog.close();
                    });
                    cancelBtn.addEventListener('click', function() {
                        dialog.close();
                    });

                    dialog.addEventListener('click', function(e) {
                        if (e.target === dialog) dialog.close();
                    });

                    dialog.addEventListener('close', function() {
                        dialog.remove();
                        resolve(result);
                    });

                    document.body.appendChild(dialog);
                    dialog.showModal();
                });
            }

            window.confirmDelete = confirmDelete;

            document.addEventListener('submit', function(e) {
                var form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (!form.hasAttribute('data-delete-confirm')) return;
                if (form.dataset.dcConfirmed === '1') return;

                e.preventDefault();

                var submitter = e.submitter;

                confirmDelete({
                    title: form.dataset.dcTitle,
                    message: form.dataset.dcMessage,
                    confirm: form.dataset.dcConfirm,
                    cancel: form.dataset.dcCancel
                }).then(function(ok) {
                    if (!ok) return;

                    form.dataset.dcConfirmed = '1';

                    if (submitter) submitter.disabled = true;

                    form.requestSubmit();
                });
            });

            window.addEventListener('pageshow', function(e) {
                if (!e.persisted) return;

                document.querySelectorAll('form[data-delete-confirm]').forEach(function(f) {
                    delete f.dataset.dcConfirmed;
                    f.querySelectorAll('button:disabled').forEach(function(b) {
                        b.disabled = false;
                    });
                });
            });
        })
        ();
    </script>
@endonce
