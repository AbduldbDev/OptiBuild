<div id="sidebar-backdrop"
    class="fixed inset-0 z-45 bg-black/40 opacity-0 pointer-events-none transition-opacity duration-200 lg:hidden"
    aria-hidden="true"></div>

<aside id="app-sidebar"
    class="fixed left-0 top-0 h-screen w-70 bg-bg-sidebar border-r border-border z-50 flex flex-col justify-between overflow-y-auto overflow-x-hidden transition-[width,transform] duration-200 ease-out">
    <div class="flex flex-col">
        <div class="sidebar-logo p-2 border-b border-border/60 overflow-hidden flex items-center">
           
            <img alt="OptiBuild Logo" class="logo-full h-12 w-auto max-w-none object-contain"
                src="{{ asset('assets/images/logo.png') }}" />
           
            <img alt="OptiBuild" class="logo-mini hidden h-12 w-12 object-contain mx-auto"
                src="{{ asset('assets/images/logo-icon.png') }}" />
        </div>

    
        <nav id="sidebar-nav" class="px-space-md py-space-md flex flex-col gap-1" aria-label="Main navigation"></nav>
    </div>

    <div class="p-space-md border-t border-border bg-surface">
        <div class="sidebar-user flex items-center gap-3 mb-space-sm">

            <div
                class="w-10 h-10 rounded-full bg-primary-tint text-primary flex items-center justify-center font-label-md text-label-md font-semibold shrink-0 overflow-hidden">

                @if (Auth::check() && Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}"
                        class="w-full h-full object-cover" />
                @else
                    @php
                        $nameParts = preg_split('/\s+/', trim(Auth::user()->name ?? 'Guest'));
                        $initials =
                            count($nameParts) > 1
                                ? strtoupper(substr($nameParts[0], 0, 1) . substr(end($nameParts), 0, 1))
                                : strtoupper(substr($nameParts[0], 0, 1));
                    @endphp

                    {{ $initials }}
                @endif

            </div>

            <div class="sidebar-label flex flex-col min-w-0 flex-1">

                @auth
                    @php
                        $user = Auth::user();

                        $honorific = match ($user->designation) {
                            'civil_eng', 'site_eng' => 'Engr.',
                            'lgu_official' => 'Hon.',
                            'proj_mgr' => 'PM',
                            default => match ($user->functional_role) {
                                'municipal' => 'Hon.',
                                'evaluator' => 'Evaluator',
                                'research' => 'Researcher',
                                default => '',
                            },
                        };
                    @endphp

                    <span class="font-label-md text-label-md text-text-primary font-semibold truncate">
                        {{ $honorific ? $honorific . ' ' : '' }}{{ $user->name }}
                    </span>
                @endauth

                <span class="font-caption text-caption text-text-muted truncate">
                    {{ Auth::user()->email }}
                </span>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="sidebar-link h-10 w-full rounded-full border border-border flex items-center justify-center gap-2 text-text-secondary hover:bg-risk-very-high-tint hover:text-risk-very-high hover:border-risk-very-high transition-colors font-label-md text-label-md"
                data-path="login" href="#" title="Sign out">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span class="sidebar-label">Sign out</span>
            </button>
        </form>
    </div>
</aside>
