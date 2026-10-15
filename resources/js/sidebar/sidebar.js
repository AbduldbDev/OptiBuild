import { sidebarLinks } from "./data";

const STORAGE_KEY = "optibuild.sidebar";
const root = document.documentElement;
const desktop = window.matchMedia("(min-width: 1024px)");

const ACTIVE_CLASSES =
    "bg-primary-tint text-primary-container font-semibold shadow-sm";
const IDLE_CLASSES =
    "text-text-secondary hover:bg-surface-container hover:text-on-surface font-label-md text-label-md";

const escapeHtml = (s = "") =>
    String(s).replace(
        /[&<>"']/g,
        (c) =>
            ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;",
            })[c],
    );

const readState = () => {
    try {
        return localStorage.getItem(STORAGE_KEY);
    } catch (e) {
        return null;
    }
};

const writeState = (value) => {
    try {
        localStorage.setItem(STORAGE_KEY, value);
    } catch (e) {
        /* storage unavailable, ignore */
    }
};

function currentPath() {
    const first = window.location.pathname
        .replace(/^\/|\/$/g, "")
        .split("/")[0];
    return first || "dashboard";
}

function syncAria() {
    const expanded = desktop.matches
        ? !root.classList.contains("sidebar-collapsed")
        : root.classList.contains("sidebar-open");
    document
        .querySelectorAll("[data-sidebar-toggle]")
        .forEach((btn) => btn.setAttribute("aria-expanded", String(expanded)));
}

// Desktop: restore saved state. Mobile: always start closed.
function applyLayout() {
    root.classList.remove("sidebar-open");
    root.classList.toggle(
        "sidebar-collapsed",
        desktop.matches && readState() === "collapsed",
    );
    syncAria();
}

function toggleSidebar() {
    if (desktop.matches) {
        const collapsed = root.classList.toggle("sidebar-collapsed");
        writeState(collapsed ? "collapsed" : "expanded");
    } else {
        root.classList.toggle("sidebar-open");
    }
    syncAria();
}

function closeMobile() {
    if (!desktop.matches && root.classList.contains("sidebar-open")) {
        root.classList.remove("sidebar-open");
        syncAria();
    }
}

document.addEventListener("DOMContentLoaded", () => {
    applyLayout();

    document
        .querySelectorAll("[data-sidebar-toggle]")
        .forEach((btn) => btn.addEventListener("click", toggleSidebar));

    document
        .getElementById("sidebar-backdrop")
        ?.addEventListener("click", closeMobile);
    document.getElementById("sidebar-nav")?.addEventListener("click", (e) => {
        if (e.target.closest("a")) closeMobile();
    });
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeMobile();
    });

    desktop.addEventListener("change", applyLayout);

    window.addEventListener("storage", (e) => {
        if (e.key === STORAGE_KEY) applyLayout();
    });
});
