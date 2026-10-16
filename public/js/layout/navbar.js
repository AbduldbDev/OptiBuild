document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("profile-menu-toggle");
    const menu = document.getElementById("profile-menu");

    if (!toggle || !menu) return;

    function closeMenu() {
        menu.classList.add("hidden");
        toggle.setAttribute("aria-expanded", "false");
    }

    function toggleMenu() {
        const isHidden = menu.classList.contains("hidden");

        menu.classList.toggle("hidden");
        toggle.setAttribute("aria-expanded", String(isHidden));
    }

    toggle.addEventListener("click", (event) => {
        event.stopPropagation();
        toggleMenu();
    });

    document.addEventListener("click", (event) => {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeMenu();
            toggle.focus();
        }
    });
});
