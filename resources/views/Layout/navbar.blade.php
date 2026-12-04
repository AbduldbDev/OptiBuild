<header id="app-header"
    class="fixed top-0 left-(--sidebar-w) right-0 h-16 bg-surface/80 backdrop-blur-xl border-b border-border z-40 flex items-center justify-between px-4 lg:px-space-xl transition-[left] duration-200 ease-out">
    <div class="flex items-center gap-space-md">
        <button type="button" data-sidebar-toggle aria-label="Toggle sidebar" aria-controls="app-sidebar"
            aria-expanded="true"
            class="cursor-pointer w-9 h-9 rounded-full hover:bg-surface-container-low flex items-center justify-center text-text-secondary transition-colors">
            <span class="material-symbols-outlined text-[22px]">menu</span>
        </button>

        {{-- Live date & time --}}
        <div id="live-clock" class="flex items-center gap-3 pl-space-md border-l border-border text-text-secondary"
            role="timer" aria-label="Current date and time">
            <span class="material-symbols-outlined text-[20px] hidden sm:inline">schedule</span>
            <div class="flex flex-col leading-tight">
                <time id="clock-time" datetime=""
                    class="font-label-md text-label-md font-semibold text-text-primary tabular-nums">--:--:--</time>
                <span id="clock-date" class="hidden sm:block font-caption text-caption text-text-muted">&nbsp;</span>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-space-md">
        <div
            class="hidden sm:flex items-center gap-2 bg-surface-container-low px-3 py-1.5 rounded-full border border-border text-text-secondary">
            <span class="material-symbols-outlined text-[18px]">location_city</span>
            <span class="font-caption text-caption font-medium">Province of Laguna</span>
        </div>
        {{-- <button
            class="cursor-pointer w-9 h-9 rounded-full hover:bg-surface-container-low flex items-center justify-center text-text-secondary transition-colors"
            type="button">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
        </button> --}}
        <div class="relative">
            <button type="button" id="profile-menu-toggle" aria-label="Open profile menu" aria-haspopup="true"
                aria-expanded="false"
                class="cursor-pointer w-9 h-9 rounded-full bg-primary flex items-center justify-center
               hover:ring-2 hover:ring-primary/30 transition-all focus:outline-none">

                @if (Auth::check() && Auth::user()->avatar)
                    <img src="{{ asset(Auth::user()->avatar) }}" alt="Profile"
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

                <a href="{{ route('settings.profile') }}" role="menuitem"
                    class="cursor-pointer flex items-center gap-3 px-4 py-3 text-sm text-text-primary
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
                            class="cursor-pointer w-full flex items-center gap-3 px-4 py-3 text-sm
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
    (function() {
        const timeEl = document.getElementById('clock-time');
        const dateEl = document.getElementById('clock-date');
        if (!timeEl || !dateEl) return;

        const TIME_ZONE = 'Asia/Manila';

        const timeFmt = new Intl.DateTimeFormat('en-PH', {
            timeZone: TIME_ZONE,
            hour: 'numeric',
            minute: '2-digit',
            second: '2-digit',
            hour12: true,
        });

        const dateFmt = new Intl.DateTimeFormat('en-PH', {
            timeZone: TIME_ZONE,
            weekday: 'short',
            month: 'long',
            day: 'numeric',
            year: 'numeric',
        });

        function tick() {
            const now = new Date();
            timeEl.textContent = timeFmt.format(now);
            timeEl.setAttribute('datetime', now.toISOString());
            dateEl.textContent = dateFmt.format(now);
        }

        tick();
        setTimeout(function loop() {
            tick();
            setTimeout(loop, 1000 - (Date.now() % 1000));
        }, 1000 - (Date.now() % 1000));
    })();
</script>
<script src="{{ asset('/js/layout/navbar.js') }}"></script>
