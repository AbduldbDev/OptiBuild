/*
 * Table skeleton loader support.
 *
 * Skeleton placeholder rows are rendered server-side by the
 * x-table-skeleton component (tagged with [data-table-skeleton]) so the
 * table shows shimmer rows immediately while the rest of the HTML paints
 * (real rows are hidden by CSS while skeleton rows exist).
 *
 * The placeholders stay visible for at least MIN_DISPLAY_MS — measured
 * from the moment the script executes (while the HTML is still parsing) —
 * and are then removed, revealing the real rows.
 */
(function () {
    "use strict";

    var MIN_DISPLAY_MS = 1000;
    var startedAt = Date.now();

    function clear() {
        document
            .querySelectorAll("[data-table-skeleton]")
            .forEach(function (node) {
                node.remove();
            });
    }

    function onReady() {
        var remaining = Math.max(0, MIN_DISPLAY_MS - (Date.now() - startedAt));
        setTimeout(clear, remaining);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", onReady);
    } else {
        onReady();
    }
})();
