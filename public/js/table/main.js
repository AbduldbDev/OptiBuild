(function () {
    const BTN =
        "cursor-pointer h-9 w-9 shrink-0 inline-flex items-center justify-center rounded-full font-label-md text-[13px] transition-all duration-200";

    const BTN_IDLE =
        "cursor-pointer bg-surface-container text-text-secondary shadow-sm hover:bg-surface-container-high hover:text-text-primary hover:shadow-md";

    const BTN_ACTIVE =
        "cursor-pointer  bg-primary text-on-primary shadow-md shadow-primary/25 ring-1 ring-primary/20";

    const BTN_OFF = "opacity-40 pointer-events-none shadow-none";

    function compare(a, b) {
        const na = Number(a),
            nb = Number(b);
        if (a !== "" && b !== "" && !isNaN(na) && !isNaN(nb)) return na - nb;
        return a.localeCompare(b, undefined, {
            numeric: true,
            sensitivity: "base",
        });
    }

    function init(root) {
        if (root.dataset.ready) return;
        root.dataset.ready = "1";

        const tbody = root.querySelector("tbody");
        const emptyRow = tbody.querySelector("[data-empty]");
        const headers = [...root.querySelectorAll("thead th")];
        const searchInput = root.querySelector("[data-lt-search]");
        const perPageSelect = root.querySelector("[data-lt-per-page]");
        const info = root.querySelector("[data-lt-info]");
        const pager = root.querySelector("[data-lt-pages]");

        // Skeleton placeholder rows are never data rows: they are excluded
        // here and removed later by table/skeleton.js.
        const rows = [
            ...tbody.querySelectorAll(
                ":scope > tr:not([data-empty]):not([data-table-skeleton])",
            ),
        ].map((el, i) => {
            const cells = [...el.children];
            const text = cells
                .filter(
                    (_, c) =>
                        headers[c] && !headers[c].hasAttribute("data-nosearch"),
                )
                .map((td) => td.textContent)
                .join(" ")
                .replace(/\s+/g, " ")
                .toLowerCase();
            return {
                el,
                i,
                cells,
                text,
            };
        });

        const state = {
            query: "",
            col: null,
            dir: 1, // 1 = asc, -1 = desc
            page: 1,
            perPage: parseInt(root.dataset.perPage, 10) || 10,
        };

        const cellValue = (row, c) => {
            const td = row.cells[c];
            return td ? (td.dataset.sort ?? td.textContent.trim()) : "";
        };

        function setActive(el, on) {
            if (!el) return;
            el.classList.toggle("text-primary-light", on);
            el.classList.toggle("opacity-30", !on);
        }

        function pageButton(label, page, opts = {}) {
            const b = document.createElement("button");
            b.type = "button";
            b.textContent = label;
            b.className = [
                BTN,
                opts.active ? BTN_ACTIVE : BTN_IDLE,
                opts.disabled ? BTN_OFF : "",
            ].join(" ");
            if (opts.active) b.setAttribute("aria-current", "page");
            if (opts.aria) b.setAttribute("aria-label", opts.aria);
            b.addEventListener("click", () => {
                state.page = page;
                render();
            });
            return b;
        }

        function renderPager(pages) {
            if (!pager) return;
            pager.replaceChildren();
            if (pages <= 1) return;

            pager.append(
                pageButton("<", state.page - 1, {
                    disabled: state.page === 1,
                    aria: "Previous page",
                }),
            );

            const wanted = [
                ...new Set([
                    1,
                    pages,
                    state.page - 1,
                    state.page,
                    state.page + 1,
                ]),
            ]
                .filter((p) => p >= 1 && p <= pages)
                .sort((a, b) => a - b);

            let last = 0;
            wanted.forEach((p) => {
                if (p - last > 1) {
                    const gap = document.createElement("span");
                    gap.textContent = "…";
                    gap.className = "px-1 text-text-muted";
                    pager.append(gap);
                }

                pager.append(
                    pageButton(String(p), p, {
                        active: p === state.page,
                        aria: "Page " + p,
                    }),
                );

                last = p;
            });

            pager.append(
                pageButton(">", state.page + 1, {
                    disabled: state.page === pages,
                    aria: "Next page",
                }),
            );
        }

        function render() {
            // 1. order (sorting reorders the real DOM rows)
            const ordered =
                state.col === null
                    ? rows
                    : [...rows].sort(
                          (a, b) =>
                              compare(
                                  cellValue(a, state.col),
                                  cellValue(b, state.col),
                              ) * state.dir || a.i - b.i,
                      );
            ordered.forEach((r) => tbody.insertBefore(r.el, emptyRow));

            // 2. filter
            const matches = state.query
                ? ordered.filter((r) => r.text.includes(state.query))
                : ordered;

            // 3. paginate
            const pages = Math.max(
                1,
                Math.ceil(matches.length / state.perPage),
            );
            state.page = Math.min(Math.max(state.page, 1), pages);
            const start = (state.page - 1) * state.perPage;
            const visible = new Set(
                matches.slice(start, start + state.perPage),
            );

            rows.forEach((r) =>
                r.el.classList.toggle("hidden", !visible.has(r)),
            );
            emptyRow.classList.toggle("hidden", matches.length > 0);

            // 4. header sort state
            headers.forEach((th, c) => {
                if (!th.hasAttribute("data-sortable")) return;
                const active = state.col === c;
                th.setAttribute(
                    "aria-sort",
                    active
                        ? state.dir === 1
                            ? "ascending"
                            : "descending"
                        : "none",
                );
                setActive(
                    th.querySelector("[data-asc]"),
                    active && state.dir === 1,
                );
                setActive(
                    th.querySelector("[data-desc]"),
                    active && state.dir === -1,
                );
            });

            // 5. info + pager
            if (info) {
                info.textContent =
                    matches.length === 0
                        ? "No results"
                        : `Showing ${start + 1}–${Math.min(start + state.perPage, matches.length)} of ${matches.length}` +
                          (state.query ? ` (filtered from ${rows.length})` : "");
            }
            renderPager(pages);
        }

        function sortBy(c) {
            if (state.col === c) {
                state.dir = -state.dir;
            } else {
                state.col = c;
                state.dir = 1;
            }
            state.page = 1;
            render();
        }

        headers.forEach((th, c) => {
            if (!th.hasAttribute("data-sortable")) return;
            th.addEventListener("click", () => sortBy(c));
            th.addEventListener("keydown", (e) => {
                if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    sortBy(c);
                }
            });
        });

        if (searchInput) {
            let timer;
            searchInput.addEventListener("input", () => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    state.query = searchInput.value.trim().toLowerCase();
                    state.page = 1;
                    render();
                }, 150);
            });
        }

        if (perPageSelect) {
            perPageSelect.addEventListener("change", () => {
                state.perPage = parseInt(perPageSelect.value, 10) || 10;
                state.page = 1;
                render();
            });
        }

        render();
    }

    function initAll() {
        document.querySelectorAll("[data-live-table]").forEach(init);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAll);
    } else {
        initAll();
    }
})();
