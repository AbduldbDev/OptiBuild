/*
 * Form loading overlay.
 *
 * Any <form data-loading-form> shows the overlay (x-loading-overlay
 * component) while it submits. The overlay rotates through a sequence of
 * status texts with a fade-in animation, shows an animated icon with
 * pulsing rings and an indeterminate progress bar.
 *
 * Optional: set data-overlay-target="<overlay-id>" on the form to pick a
 * specific overlay when a page has more than one.
 */
(function () {
    "use strict";

    var TEXT_INTERVAL_MS = 1500;

    function show(overlay) {
        if (!overlay.hasAttribute("hidden")) return; // already running

        var texts = [];
        try {
            texts = JSON.parse(overlay.dataset.overlayTexts || "[]");
        } catch (error) {}
        if (!texts.length) texts = ["Please wait…"];

        var textEl = overlay.querySelector("[data-overlay-text]");
        var index = 0;

        function swapText(text) {
            if (!textEl) return;
            textEl.classList.remove("ob-text-in");
            void textEl.offsetWidth; // restart the entrance animation
            textEl.textContent = text;
            textEl.classList.add("ob-text-in");
        }

        overlay.hidden = false;
        // Double rAF so the opacity transition runs after display flips on.
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                overlay.classList.remove("opacity-0", "pointer-events-none");
            });
        });

        var intervalId = setInterval(function () {
            index = (index + 1) % texts.length;
            swapText(texts[index]);
        }, TEXT_INTERVAL_MS);

        overlay.__stopTexts = function () {
            clearInterval(intervalId);
        };
    }

    function hide(overlay) {
        if (overlay.__stopTexts) overlay.__stopTexts();
        overlay.classList.add("opacity-0", "pointer-events-none");
        overlay.hidden = true;
    }

    function hideAll() {
        document
            .querySelectorAll("[data-loading-overlay]")
            .forEach(function (overlay) {
                if (!overlay.hasAttribute("hidden")) hide(overlay);
            });
    }

    function bind() {
        document.querySelectorAll("[data-loading-form]").forEach(function (form) {
            if (form.dataset.overlayBound) return;
            form.dataset.overlayBound = "1";

            form.addEventListener("submit", function () {
                var target = form.getAttribute("data-overlay-target");
                var overlay = document.getElementById(target || "loading-overlay");
                if (overlay) show(overlay);
            });
        });
    }

    // Restoring the page from the back/forward cache should never show a
    // stale overlay.
    window.addEventListener("pageshow", function (event) {
        if (event.persisted) hideAll();
    });

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", bind);
    } else {
        bind();
    }
})();
