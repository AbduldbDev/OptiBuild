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

        @php
            $activeClasses =
                'bg-primary-tint text-primary-container font-semibold shadow-sm font-label-md text-label-md';
            $idleClasses =
                'text-text-secondary hover:bg-surface-container hover:text-on-surface font-label-md text-label-md';

            $links = [
                [
                    'path' => '/dashboard',
                    'label' => 'Dashboard',
                    'icon' => 'fa-solid fa-chart-line',
                    'info' => null,
                    'allowed_types' => ['admin', 'user'],
                ],
                [
                    'path' => '/risk-assessment',
                    'label' => 'Risk Assessment',
                    'icon' => 'fa-solid fa-shield-halved',
                    'info' => null,
                    'allowed_types' => ['admin', 'user'],
                ],
                [
                    'path' => '/contractor',
                    'label' => 'Contractors',
                    'icon' => 'fa-solid fa-building',
                    'allowed_types' => ['admin', 'user'],
                ],
                [
                    'path' => '/risk-settings',
                    'label' => 'Risk Settings',
                    'icon' => 'fa-solid fa-gear',
                    'allowed_types' => ['admin', 'user'],
                ],
                [
                    'path' => '/risk-recommendations',
                    'label' => 'Risk Recommendations',
                    'icon' => 'fa-solid fa-gear',
                    'allowed_types' => ['admin', 'user'],
                ],
                [
                    'path' => '/risk-levels',
                    'label' => 'Risk Levels',
                    'icon' => 'fa-solid fa-gear',
                    'allowed_types' => ['admin', 'user'],
                ],
                [
                    'path' => '/risk-caps',
                    'label' => 'Risk Caps',
                    'icon' => 'fa-solid fa-gear',
                    'allowed_types' => ['admin', 'user'],
                ],
                [
                    'path' => '/users',
                    'label' => 'User Management',
                    'icon' => 'fa-solid fa-users',
                    'allowed_types' => ['admin', 'user'],
                ],
            ];

            $userType = Auth::user()?->user_type;

            $accessibleLinks = collect($links)->filter(
                fn($link) => in_array($userType, $link['allowed_types'] ?? [], true),
            );
        @endphp

        <nav id="sidebar-nav" class="px-space-md py-space-md flex flex-col gap-1" aria-label="Main navigation">
            @foreach ($accessibleLinks as $link)
                @php
                    $path = trim($link['path'], '/');

                    $isActive = request()->is($path) || request()->is($path . '/*');

                    $href = url($link['path']);
                @endphp

                <a href="{{ $href }}" data-path="{{ $link['path'] }}" title="{{ $link['label'] }}"
                    @if ($isActive) aria-current="page" @endif
                    class="sidebar-link h-12 px-4 rounded-full flex items-center justify-between transition-all {{ $isActive ? $activeClasses : $idleClasses }}">
                    <div class="flex items-center gap-3">
                        <i class="{{ $link['icon'] }} text-[18px] w-5 text-center shrink-0" aria-hidden="true"></i>

                        <span class="sidebar-label whitespace-nowrap">
                            {{ $link['label'] }}
                        </span>
                    </div>

                    @if (!empty($link['info']))
                        <i class="sidebar-label fa-solid fa-circle-info text-[14px] text-text-muted"
                            title="{{ $link['info'] }}" aria-hidden="true"></i>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    <div class="p-space-md border-t border-border bg-surface">
        <div class="sidebar-user flex items-center gap-3 mb-space-sm">

            <div
                class="w-10 h-10 rounded-full bg-primary-tint text-primary flex items-center justify-center font-label-md text-label-md font-semibold shrink-0 overflow-hidden">

                @if (Auth::check() && Auth::user()->avatar)
                    <img src="{{ asset(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}"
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
                            'Civil Engineer', 'Site / QA Engineer' => 'Engr.',
                            'Municipal Planning Officer' => 'Hon.',
                            'Project Manager' => 'PM',
                            default => match ($user->functional_role) {
                                'Municipal Engineering Office (LGU)' => 'Hon.',
                                'Technical Evaluator / Auditor' => 'Evaluator',
                                default => 'Mr.',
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
                <i class="fa-solid fa-right-from-bracket text-[16px]" aria-hidden="true"></i>
                <span class="sidebar-label">Sign out</span>
            </button>
        </form>
    </div>
</aside>
