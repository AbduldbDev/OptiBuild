@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">

        {{-- Page heading --}}
        <div class="flex flex-col gap-space-sm">
            <x-page-title title="Weather" subtitle="Real-time conditions and forecasts for your current location." />
        </div>

        {{-- ================================================================ --}}
        {{-- 1. Location state panel: detecting / permission issues / unsupported --}}
        {{-- ================================================================ --}}
        <div id="weather-location-state" class="hidden">
            <div
                class="bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] min-h-[38vh] flex flex-col items-center justify-center gap-space-sm px-space-lg py-space-xl text-center">

                <div class="relative flex items-center justify-center w-16 h-16 rounded-full bg-primary-tint/60">
                    <span id="weather-location-spinner"
                        class="hidden material-symbols-outlined text-[32px] text-primary-light animate-spin">progress_activity</span>

                </div>

                <div class="flex flex-col gap-1 max-w-md">
                    <h2 id="weather-location-title"
                        class="font-headline-md text-[16px] leading-tight font-bold text-text-primary">
                        Detecting your location…
                    </h2>
                    <p id="weather-location-message" class="font-body-md text-[13px] leading-snug text-text-muted">
                        Allow location access in your browser so we can show the weather around you.
                    </p>
                </div>

                <div id="weather-btn-retry-wrap" class="hidden">
                    <button type="button" id="weather-btn-retry-location" data-action="enable-location"
                        class="group flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-primary-container via-primary-light to-primary-container text-on-primary font-label-md text-[13px] shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.99] transition-all w-full sm:w-auto">
                        <span class="material-symbols-outlined text-[18px]">location_on</span>
                        <span id="weather-btn-retry-label">Enable Location</span>
                    </button>
                </div>

                <div id="weather-btn-refresh-location-wrap" class="hidden">
                    <button type="button" data-action="refresh-location"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-full border border-border bg-surface hover:bg-surface-container text-text-secondary hover:text-text-primary font-label-md text-[12px] font-semibold transition-colors w-full sm:w-auto">
                        <span class="material-symbols-outlined text-[16px]">my_location</span>
                        <span>Refresh Location</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- ================================================================ --}}
        {{-- 2. Weather data error panel                                       --}}
        {{-- ================================================================ --}}
        <div id="weather-error-state" class="hidden">
            <div
                class="bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] min-h-[32vh] flex flex-col items-center justify-center gap-space-sm px-space-lg py-space-xl text-center">
                <div class="relative flex items-center justify-center w-16 h-16 rounded-full bg-risk-high-tint">
                    <span class="material-symbols-outlined text-[32px] text-risk-high">cloud_off</span>
                </div>

                <div class="flex flex-col gap-1 max-w-md">
                    <h2 class="font-headline-md text-[16px] leading-tight font-bold text-text-primary">
                        Weather data unavailable
                    </h2>
                    <p class="font-body-md text-[13px] leading-snug text-text-muted">
                        We couldn't reach the weather service. Check your internet connection and try again.
                    </p>
                </div>

                <button type="button" data-action="retry-weather"
                    class="flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-primary-container via-primary-light to-primary-container text-on-primary font-label-md text-[13px] shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.99] transition-all w-full sm:w-auto">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    <span>Try Again</span>
                </button>
            </div>
        </div>

        {{-- ================================================================ --}}
        {{-- 3. Skeleton loaders while data is fetched                         --}}
        {{-- ================================================================ --}}
        <div id="weather-skeleton" class="hidden">
            <div class="flex flex-col gap-space-md">

                {{-- Current conditions skeleton --}}
                <div class="bg-surface rounded-[20px] p-space-lg md:p-space-xl shadow-[0_4px_24px_rgba(23,69,121,0.06)]">
                    <div class="flex flex-col lg:flex-row lg:items-center gap-space-lg animate-pulse">
                        <div class="flex flex-col gap-2 flex-1">
                            <div class="h-3 w-40 rounded-full bg-surface-container"></div>
                            <div class="h-2.5 w-28 rounded-full bg-surface-container"></div>
                            <div class="flex items-end gap-3 mt-2">
                                <div class="h-14 w-28 rounded-lg bg-surface-container"></div>
                                <div class="flex flex-col gap-2 pb-1">
                                    <div class="h-4 w-32 rounded-full bg-surface-container"></div>
                                    <div class="h-3 w-24 rounded-full bg-surface-container"></div>
                                </div>
                            </div>
                            <div class="h-2.5 w-48 rounded-full bg-surface-container mt-2"></div>
                        </div>
                        <div class="w-20 h-20 rounded-full bg-surface-container shrink-0"></div>
                    </div>

                    <div
                        class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-space-sm mt-space-lg pt-space-lg border-t border-border/60 animate-pulse">
                        @foreach (range(1, 8) as $tile)
                            <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5">
                                <div class="w-8 h-8 rounded-full bg-surface-container shrink-0"></div>
                                <div class="flex flex-col gap-1.5 flex-1">
                                    <div class="h-2.5 w-14 rounded-full bg-surface-container"></div>
                                    <div class="h-3 w-10 rounded-full bg-surface-container"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Hourly forecast skeleton --}}
                <div class="bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden">
                    <div class="px-space-lg py-space-md border-b border-border/60 animate-pulse">
                        <div class="h-4 w-36 rounded-full bg-surface-container"></div>
                    </div>
                    <div class="px-space-md py-space-md flex gap-space-sm overflow-hidden animate-pulse">
                        @foreach (range(1, 8) as $slot)
                            <div class="shrink-0 w-[72px] rounded-lg bg-bg-app px-2 py-3 flex flex-col items-center gap-2">
                                <div class="h-2.5 w-10 rounded-full bg-surface-container"></div>
                                <div class="w-6 h-6 rounded-full bg-surface-container"></div>
                                <div class="h-3 w-8 rounded-full bg-surface-container"></div>
                                <div class="h-2 w-9 rounded-full bg-surface-container"></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 7-day forecast skeleton --}}
                <div class="bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden">
                    <div class="px-space-lg py-space-md border-b border-border/60 animate-pulse">
                        <div class="h-4 w-32 rounded-full bg-surface-container"></div>
                    </div>
                    <div class="px-space-lg divide-y divide-border/60 animate-pulse">
                        @foreach (range(1, 5) as $row)
                            <div class="flex items-center gap-3 py-3.5">
                                <div class="flex flex-col gap-1.5 w-16 sm:w-24 shrink-0">
                                    <div class="h-3 w-12 rounded-full bg-surface-container"></div>
                                    <div class="h-2.5 w-16 rounded-full bg-surface-container"></div>
                                </div>
                                <div class="w-7 h-7 rounded-full bg-surface-container shrink-0"></div>
                                <div class="h-3 flex-1 max-w-[180px] rounded-full bg-surface-container"></div>
                                <div class="ml-auto flex items-center gap-2 shrink-0">
                                    <div class="h-2.5 w-7 rounded-full bg-surface-container"></div>
                                    <div class="h-1.5 w-14 sm:w-24 rounded-full bg-surface-container"></div>
                                    <div class="h-3 w-7 rounded-full bg-surface-container"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ================================================================ --}}
        {{-- 4. Weather dashboard                                              --}}
        {{-- ================================================================ --}}
        <div id="weather-dashboard" class="hidden">
            <div class="flex flex-col gap-space-md">

                {{-- Current conditions card --}}
                <div
                    class="relative overflow-hidden bg-surface rounded-[20px] p-space-lg md:p-space-xl shadow-[0_4px_24px_rgba(23,69,121,0.06)]">
                    <div
                        class="absolute -right-12 -top-12 w-64 h-64 bg-primary-tint/50 rounded-full blur-3xl pointer-events-none">
                    </div>

                    {{-- Card top bar: live label + updated + actions --}}
                    <div class="relative flex items-center justify-between gap-space-sm">
                        <span class="font-overline text-overline uppercase tracking-widest text-text-muted">Live
                            Conditions</span>

                        <div class="flex items-center gap-space-sm shrink-0">
                            <span class="hidden sm:inline font-caption text-caption text-text-muted">Updated
                                <span id="weather-updated">—</span></span>
                            <button type="button" data-action="refresh-weather" title="Refresh weather"
                                aria-label="Refresh weather"
                                class="w-9 h-9 inline-flex items-center justify-center rounded-full bg-surface hover:bg-primary-tint text-primary-light shadow-sm border border-border transition-colors">
                                <span class="material-symbols-outlined text-[18px]">refresh</span>
                            </button>
                            <button type="button" data-action="refresh-location" title="Refresh location"
                                aria-label="Refresh location"
                                class="w-9 h-9 inline-flex items-center justify-center rounded-full bg-surface hover:bg-primary-tint text-primary-light shadow-sm border border-border transition-colors">
                                <span class="material-symbols-outlined text-[18px]">my_location</span>
                            </button>
                        </div>
                    </div>

                    <div class="relative flex flex-col lg:flex-row lg:items-center gap-space-lg">
                        {{-- Primary focus: temperature + condition --}}
                        <div class="flex flex-col min-w-0 flex-1">
                            <div class="flex items-center gap-1 font-label-md text-label-md text-text-muted">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                                <span class="js-loc-primary truncate">—</span>
                            </div>
                            <span class="js-loc-secondary font-caption text-caption text-text-muted">—</span>

                            <div class="flex items-end gap-3 mt-2">
                                <span id="weather-temp"
                                    class="font-display text-[56px] md:text-[64px] leading-none text-primary-container font-bold tracking-tight">—</span>
                                <div class="flex flex-col pb-1.5 min-w-0">
                                    <span id="weather-condition"
                                        class="font-headline-md text-headline-md text-text-primary font-bold truncate">—</span>
                                    <span id="weather-feels"
                                        class="font-body-lg text-body-lg text-text-secondary whitespace-nowrap">—</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 mt-3 font-label-md text-label-md text-text-secondary">
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px] text-sky-600">south</span>
                                    <span id="weather-min" class="font-semibold text-text-primary">—</span>
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px] text-risk-high">north</span>
                                    <span id="weather-max" class="font-semibold text-text-primary">—</span>
                                </span>
                            </div>
                        </div>

                        {{-- Condition icon + sun times --}}
                        <div class="flex flex-col items-center lg:items-end gap-space-md shrink-0">


                            <div class="flex lg:flex-col gap-space-md font-caption text-caption text-text-muted">
                                <span class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">wb_twilight</span>
                                    Sunrise
                                    <span id="weather-sunrise" class="font-semibold text-text-secondary">—</span>
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]">bedtime</span>
                                    Sunset
                                    <span id="weather-sunset" class="font-semibold text-text-secondary">—</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Detail tiles --}}
                    <div
                        class="relative grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-space-sm mt-space-lg pt-space-lg border-t border-border/60">
                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5">
                            <span
                                class="material-symbols-outlined text-[20px] text-primary-light shrink-0">humidity_mid</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">Humidity</span>
                                <span id="weather-humidity"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5">
                            <span class="material-symbols-outlined text-[20px] text-primary-light shrink-0">air</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">Wind Speed</span>
                                <span id="weather-wind"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5">
                            <span class="material-symbols-outlined text-[20px] text-primary-light shrink-0">explore</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">Wind
                                    Direction</span>
                                <span id="weather-wind-dir"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5">
                            <span
                                class="material-symbols-outlined text-[20px] text-primary-light shrink-0">visibility</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">Visibility</span>
                                <span id="weather-visibility"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5">
                            <span class="material-symbols-outlined text-[20px] text-primary-light shrink-0">compress</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">Pressure</span>
                                <span id="weather-pressure"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5">
                            <span class="material-symbols-outlined text-[20px] text-primary-light shrink-0">uv</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">UV Index</span>
                                <span id="weather-uv"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5 md:hidden xl:flex">
                            <span
                                class="material-symbols-outlined text-[20px] text-primary-light shrink-0">wb_twilight</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">Sunrise</span>
                                <span id="weather-sunrise-tile"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-lg bg-bg-app px-3 py-2.5 md:hidden xl:flex">
                            <span class="material-symbols-outlined text-[20px] text-primary-light shrink-0">bedtime</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-caption text-caption text-text-muted truncate">Sunset</span>
                                <span id="weather-sunset-tile"
                                    class="font-label-md text-label-md text-text-primary font-bold truncate">—</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hourly forecast --}}
                <div class="bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden">
                    <div class="flex items-center justify-between px-space-lg py-space-md border-b border-border/60">
                        <div class="flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-text-primary font-bold">
                                Hourly Forecast
                            </h3>
                            <span class="font-caption text-caption text-text-muted">Next 24 hours</span>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-text-muted">schedule</span>
                    </div>

                    <div class="px-space-md py-space-md overflow-x-auto">
                        <div id="weather-hourly" class="flex gap-space-sm snap-x"></div>
                    </div>
                </div>

                {{-- 7-day forecast --}}
                <div class="bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden">
                    <div class="flex items-center justify-between px-space-lg py-space-md border-b border-border/60">
                        <div class="flex flex-col">
                            <h3 class="font-headline-md text-headline-md text-text-primary font-bold">
                                7-Day Forecast
                            </h3>
                            <span class="font-caption text-caption text-text-muted">Week ahead at a glance</span>
                        </div>
                        <span class="material-symbols-outlined text-[18px] text-text-muted">calendar_month</span>
                    </div>

                    <div id="weather-daily" class="px-space-lg divide-y divide-border/60"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('/js/weather/weather-api.js') }}"></script>
    <script src="{{ asset('/js/weather/main.js') }}"></script>
@endsection
