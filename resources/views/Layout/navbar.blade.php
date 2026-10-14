<header id="app-header"
    class="fixed top-0 left-(--sidebar-w) right-0 h-16 bg-surface/80 backdrop-blur-xl border-b border-border z-40 flex items-center justify-between px-4 lg:px-space-xl transition-[left] duration-200 ease-out">
    <div class="flex items-center gap-space-md">
        <button type="button" data-sidebar-toggle aria-label="Toggle sidebar" aria-controls="app-sidebar"
            aria-expanded="true"
            class="w-9 h-9 rounded-full hover:bg-surface-container-low flex items-center justify-center text-text-secondary transition-colors">
            <span class="material-symbols-outlined text-[22px]">menu</span>
        </button>
    </div>

    <div class="flex items-center gap-space-md">
        <div
            class="hidden sm:flex items-center gap-2 bg-surface-container-low px-3 py-1.5 rounded-full border border-border text-text-secondary">
            <span class="material-symbols-outlined text-[18px]">location_city</span>
            <span class="font-caption text-caption font-medium">Province of Laguna</span>
        </div>
        <button
            class="w-9 h-9 rounded-full hover:bg-surface-container-low flex items-center justify-center text-text-secondary transition-colors"
            type="button">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
        </button>
        <div class="relative">
            <button type="button" id="profile-menu-toggle" aria-label="Open profile menu" aria-haspopup="true"
                aria-expanded="false"
                class="w-9 h-9 rounded-full bg-primary flex items-center justify-center
               hover:ring-2 hover:ring-primary/30 transition-all focus:outline-none">

                @if (Auth::check() && Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profile"
                        class="w-full h-full rounded-full object-cover" />
                @else
                    @php
                        $nameParts = preg_split('/\s+/', trim(Auth::user()->name ?? 'Guest'));
                        $initials =
                            count($nameParts) > 1
                                ? strtoupper(substr($nameParts[0], 0, 1) . substr(end($nameParts), 0, 1))
                                : strtoupper(substr($nameParts[0], 0, 1));
                    @endphp

                    <span class="text-on-primary ">{{ $initials }}</span>
                @endif
            </button>

            <div id="profile-menu" role="menu"
                class="hidden absolute right-0 top-12 w-56 rounded-md border border-border
               bg-surface shadow-xl overflow-hidden z-50">

                @auth
                    <div class="px-4 py-3 border-b border-border">
                        <p class="text-sm font-semibold text-text-primary truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-text-secondary truncate">
                            {{ Auth::user()->email }}
                        </p>
                    </div>
                @endauth

                <a role="menuitem"
                    class="flex items-center gap-3 px-4 py-3 text-sm text-text-primary
                   hover:bg-surface-container-low transition-colors">

                    <span class="material-symbols-outlined text-[20px]">
                        settings
                    </span>
                    <span>Settings</span>
                </a>

                <div class="border-t border-border">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" role="menuitem"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm
                           text-error hover:bg-error-container/50 transition-colors">

                            <span class="material-symbols-outlined text-[20px]">
                                logout
                            </span>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
<script>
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
</script>
