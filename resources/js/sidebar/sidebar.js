const STORAGE_KEY = "optibuild.sidebar";
const TIME_ZONE = "Asia/Manila";
const root = document.documentElement;
const desktop = window.matchMedia("(min-width: 1024px)");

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
    } catch (e) {}
};

function syncAria() {
    const expanded = desktop.matches
        ? !root.classList.contains("sidebar-collapsed")
        : root.classList.contains("sidebar-open");
    document
        .querySelectorAll("[data-sidebar-toggle]")
        .forEach((btn) => btn.setAttribute("aria-expanded", String(expanded)));
}

function setDropdown(wrap, open) {
    const menu = wrap.querySelector(".sidebar-submenu");
    const btn = wrap.querySelector(".sidebar-dropdown-toggle");
    const chevron = wrap.querySelector("[data-chevron]");
    if (!menu || !btn) return;

    menu.classList.toggle("hidden", !open);
    btn.setAttribute("aria-expanded", String(open));
    if (chevron) chevron.classList.toggle("rotate-180", open);
}

function closeAllDropdowns() {
    document
        .querySelectorAll(".sidebar-dropdown")
        .forEach((wrap) => setDropdown(wrap, false));
}

function initDropdowns() {
    document.querySelectorAll(".sidebar-dropdown-toggle").forEach((btn) => {
        btn.addEventListener("click", () => {
            const wrap = btn.closest(".sidebar-dropdown");
            const isOpen = btn.getAttribute("aria-expanded") === "true";
            setDropdown(wrap, !isOpen);
        });
    });
}

// Desktop: restore saved state. Mobile: always start closed.
function applyLayout() {
    root.classList.remove("sidebar-open");

    const collapsed = desktop.matches && readState() === "collapsed";
    root.classList.toggle("sidebar-collapsed", collapsed);

    if (collapsed) closeAllDropdowns();
    syncAria();
}

function toggleSidebar() {
    if (desktop.matches) {
        const collapsed = root.classList.toggle("sidebar-collapsed");
        writeState(collapsed ? "collapsed" : "expanded");
        if (collapsed) closeAllDropdowns();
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

function initSidebar() {
    applyLayout();
    initDropdowns();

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
}

function initClock() {
    const timeEl = document.getElementById("clock-time");
    const dateEl = document.getElementById("clock-date");
    if (!timeEl || !dateEl) return;

    const timeFmt = new Intl.DateTimeFormat("en-PH", {
        timeZone: TIME_ZONE,
        hour: "numeric",
        minute: "2-digit",
        second: "2-digit",
        hour12: true,
    });

    const dateFmt = new Intl.DateTimeFormat("en-PH", {
        timeZone: TIME_ZONE,
        weekday: "short",
        month: "long",
        day: "numeric",
        year: "numeric",
    });

    function tick() {
        const now = new Date();
        timeEl.textContent = timeFmt.format(now);
        timeEl.setAttribute("datetime", now.toISOString());
        dateEl.textContent = dateFmt.format(now);
    }

    tick();
    setTimeout(
        function loop() {
            tick();
            setTimeout(loop, 1000 - (Date.now() % 1000));
        },
        1000 - (Date.now() % 1000),
    );
}

function init() {
    initSidebar();
    initClock();
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
} else {
    init();
}
