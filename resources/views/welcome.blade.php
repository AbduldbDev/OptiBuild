<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
</head>

<body class="relative">

    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden bg-background" aria-hidden="true">
        <svg class="absolute inset-0 w-full h-full text-primary opacity-5">
            <defs>
                <pattern id="obGrid" width="48" height="48" patternUnits="userSpaceOnUse">
                    <path d="M48 0H0V48" fill="none" stroke="currentColor" stroke-width="1"></path>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#obGrid)"></rect>
        </svg>
        <div class="absolute inset-0 bg-gradient-to-b from-primary-tint/70 via-transparent to-accent-tint/50"></div>
    </div>

    <header class="fixed top-0 left-0 right-0 z-50 bg-surface/80 backdrop-blur-xl shadow-sm">
        <div class="h-20 max-w-7xl mx-auto px-margin flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('assets/images/logo.png') }}" alt="OptiBuild" class="h-10 w-auto" />
            </a>
            <a class="inline-flex items-center justify-center gap-space-xs h-12 px-space-lg rounded-full font-label-md text-label-md text-on-primary bg-gradient-to-r from-primary-container via-primary to-primary-light hover:from-primary-dark hover:to-primary shadow-md hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5"
                href="{{ route('register') }}"><span>Get Started</span></a>
        </div>
    </header>

    <main class="relative w-full pt-20 min-h-screen overflow-x-hidden">

        <div class="absolute inset-0 -z-10 pointer-events-none overflow-hidden" aria-hidden="true">
            <div
                class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-gradient-to-b from-primary-tint to-transparent blur-3xl rounded-full">
            </div>
            <div class="absolute top-[8%] -right-24 w-96 h-96 bg-secondary-tint/70 blur-2xl rounded-full ob-float-slow">
            </div>
            <div class="absolute top-[18%] -left-24 w-80 h-80 bg-primary-fixed/40 blur-2xl rounded-full ob-float"></div>
            <div
                class="absolute top-[32%] right-[6%] w-72 h-72 rounded-full border-2 border-dashed border-primary-light/30 ob-spin-slow hidden md:block">
            </div>
            <div
                class="absolute top-[40%] -left-32 w-[420px] h-[420px] bg-accent-tint/70 blur-3xl rounded-full ob-drift">
            </div>
            <div class="absolute top-[52%] right-0 w-96 h-96 bg-secondary-tint/60 blur-3xl rounded-full ob-float-slow">
            </div>
            <div
                class="absolute top-[60%] left-[4%] w-64 h-64 rounded-full border-2 border-dashed border-secondary-dark/30 ob-spin-slow hidden md:block">
            </div>
            <div class="absolute top-[70%] -left-24 w-96 h-96 bg-primary-fixed/40 blur-3xl rounded-full ob-float"></div>
            <div
                class="absolute top-[82%] right-[-6%] w-[460px] h-[460px] bg-accent-tint/70 blur-3xl rounded-full ob-drift">
            </div>
            <div class="absolute top-[12%] left-[3%] w-40 h-40 ob-dots text-primary opacity-20 hidden md:block"></div>
            <div class="absolute top-[46%] right-[3%] w-40 h-40 ob-dots text-secondary-dark opacity-20 hidden md:block">
            </div>
            <div class="absolute top-[76%] left-[5%] w-40 h-40 ob-dots text-primary opacity-20 hidden md:block"></div>
            <span
                class="material-symbols-outlined absolute top-[14%] left-[8%] text-headline-lg text-primary-light opacity-30 ob-float hidden md:block">engineering</span>
            <span
                class="material-symbols-outlined absolute top-[24%] left-[46%] text-headline-lg text-secondary-dark opacity-30 ob-float-slow hidden md:block">architecture</span>
            <span
                class="material-symbols-outlined absolute top-[10%] right-[6%] text-headline-lg text-primary-light opacity-30 ob-float-slow hidden md:block">apartment</span>
            <span
                class="material-symbols-outlined absolute top-[44%] left-[3%] text-headline-lg text-secondary-dark opacity-30 ob-float hidden md:block">foundation</span>
            <span
                class="material-symbols-outlined absolute top-[58%] right-[5%] text-headline-lg text-primary-light opacity-30 ob-float-slow hidden md:block">construction</span>
            <span
                class="material-symbols-outlined absolute top-[74%] right-[8%] text-headline-lg text-secondary-dark opacity-30 ob-float hidden md:block">straighten</span>
            <span
                class="material-symbols-outlined absolute top-[88%] left-[7%] text-headline-lg text-primary-light opacity-30 ob-float-slow hidden md:block">home_work</span>
        </div>

        <section class="relative w-full">
            <div class="relative max-w-7xl mx-auto px-margin pt-space-xl pb-space-xl lg:pt-24 lg:pb-32">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
                    <div class="lg:col-span-6 flex flex-col gap-space-md z-10">
                        <div data-aos="fade-down"
                            class="inline-flex items-center gap-space-xs self-start px-space-md py-space-xs rounded-full bg-surface text-primary shadow-sm">
                            <span class="inline-block w-2 h-2 rounded-full bg-secondary-dark animate-pulse"></span>
                            <span class="font-overline text-overline">RISK INTELLIGENCE FOR LAGUNA BUILDERS</span>
                        </div>
                        <h1 data-aos="fade-up" data-aos-delay="100"
                            class="font-display text-headline-lg-mobile sm:text-display-mobile md:text-display text-text-primary tracking-tight font-bold lg:text-[48px] lg:leading-[56px]">
                            See Delays &amp; Cost Overruns
                            <span class="text-primary-container relative inline-block">Before They Happen.<span
                                    class="absolute -bottom-1 left-0 right-0 h-1.5 bg-secondary-container rounded-full opacity-70"></span></span>
                        </h1>
                        <p data-aos="fade-up" data-aos-delay="200"
                            class="font-body-lg text-body-md sm:text-body-lg text-text-secondary max-w-xl">
                            OptiBuild scores your housing or infrastructure project from 0 to 100% and tells you what to
                            do about it, before ground is broken.
                        </p>
                        <div data-aos="fade-up" data-aos-delay="300"
                            class="flex flex-wrap items-center gap-space-md pt-space-sm">
                            <a class="inline-flex items-center justify-center gap-space-xs h-12 px-space-lg rounded-full font-label-md text-label-md text-on-primary bg-gradient-to-r from-primary-container via-primary to-primary-light hover:from-primary-dark hover:to-primary shadow-md hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5"
                                href="{{ route('register') }}">
                                <span>Create Free Account</span>
                                <span
                                    class="material-symbols-outlined text-headline-sm text-secondary-container">arrow_forward</span>
                            </a>
                            <span class="font-caption text-caption text-text-muted">Takes less than a minute</span>
                        </div>
                    </div>

                    <div class="lg:col-span-6 relative" data-aos="zoom-in" data-aos-delay="200">
                        <div
                            class="absolute -inset-4 bg-gradient-to-tr from-secondary-container/40 via-transparent to-primary-fixed/50 blur-2xl rounded-xl">
                        </div>
                        <div class="relative bg-surface rounded-lg shadow-xl p-space-lg lg:p-space-xl">
                            <div class="flex items-center justify-between pb-space-md">
                                <span class="font-overline text-overline text-text-secondary">PROJECT RISK
                                    REPORT</span>
                                <span
                                    class="font-caption text-caption font-semibold px-space-sm py-space-xs rounded-full bg-risk-moderate-tint text-risk-moderate">●
                                    Moderate</span>
                            </div>
                            <div class="grid grid-cols-2 gap-space-md">
                                <div
                                    class="flex flex-col items-center bg-surface-container-low p-space-md rounded-DEFAULT text-center">
                                    <span class="font-overline text-overline text-text-secondary">DISRUPTION</span>
                                    <div class="relative w-28 h-28 my-space-sm flex items-center justify-center">
                                        <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                            <circle class="text-surface-container-highest" cx="50"
                                                cy="50" fill="none" r="42" stroke="currentColor"
                                                stroke-width="9"></circle>
                                            <circle class="text-risk-moderate" cx="50" cy="50"
                                                fill="none" r="42" stroke="currentColor" stroke-dasharray="263.89"
                                                stroke-dashoffset="150.9" stroke-linecap="round" stroke-width="9">
                                            </circle>
                                        </svg>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center font-headline-md text-headline-sm sm:text-headline-md text-text-primary font-bold">
                                            42.8%</div>
                                    </div>
                                    <span class="font-caption text-caption text-text-secondary">Schedule risk</span>
                                </div>
                                <div
                                    class="flex flex-col items-center bg-surface-container-low p-space-md rounded-DEFAULT text-center">
                                    <span class="font-overline text-overline text-text-secondary">COST OVERRUN</span>
                                    <div class="relative w-28 h-28 my-space-sm flex items-center justify-center">
                                        <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                            <circle class="text-surface-container-highest" cx="50"
                                                cy="50" fill="none" r="42" stroke="currentColor"
                                                stroke-width="9"></circle>
                                            <circle class="text-risk-high" cx="50" cy="50"
                                                fill="none" r="42" stroke="currentColor" stroke-dasharray="263.89"
                                                stroke-dashoffset="94.1" stroke-linecap="round" stroke-width="9">
                                            </circle>
                                        </svg>
                                        <div
                                            class="absolute inset-0 flex items-center justify-center font-headline-md text-headline-sm sm:text-headline-md text-text-primary font-bold">
                                            64.3%</div>
                                    </div>
                                    <span class="font-caption text-caption text-text-secondary">Budget risk</span>
                                </div>
                            </div>
                            <div
                                class="grid grid-cols-5 gap-space-xs h-3 mt-space-md rounded-full overflow-hidden bg-surface-container-high">
                                <div class="bg-risk-very-low opacity-60"></div>
                                <div class="bg-risk-low opacity-60"></div>
                                <div class="bg-risk-moderate"></div>
                                <div class="bg-risk-high"></div>
                                <div class="bg-risk-very-high opacity-60"></div>
                            </div>
                        </div>
                        <div
                            class="absolute -bottom-6 -left-4 sm:-left-8 bg-surface shadow-lg p-space-md rounded-DEFAULT flex items-center gap-space-sm ob-float">
                            <div
                                class="w-10 h-10 rounded-full bg-accent-tint flex items-center justify-center text-primary-container">
                                <span class="material-symbols-outlined text-headline-sm">lightbulb</span>
                            </div>
                            <div>
                                <div class="font-caption text-caption text-text-muted">Recommended</div>
                                <div class="font-label-md text-label-md text-text-primary font-semibold">Alternative
                                    sourcing</div>
                            </div>
                        </div>
                        <div
                            class="absolute -top-5 -right-2 sm:-right-6 bg-surface shadow-lg px-space-md py-space-sm rounded-full flex items-center gap-space-xs ob-float-slow">
                            <span
                                class="material-symbols-outlined text-risk-very-low text-headline-sm">check_circle</span>
                            <span class="font-caption text-caption text-text-primary font-semibold">Report ready</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative max-w-7xl mx-auto px-margin w-full">
            <div data-aos="fade-up"
                class="grid grid-cols-2 lg:grid-cols-4 bg-surface/80 backdrop-blur-md rounded-lg shadow-md p-space-lg gap-space-lg">
                <div class="text-center">
                    <div class="font-stat-number text-headline-md md:text-stat-number text-primary font-bold">12</div>
                    <div class="font-caption text-caption text-text-secondary">Risk categories</div>
                </div>
                <div class="text-center">
                    <div class="font-stat-number text-headline-md md:text-stat-number text-secondary-dark font-bold">41
                    </div>
                    <div class="font-caption text-caption text-text-secondary">Risk indicators</div>
                </div>
                <div class="text-center">
                    <div class="font-stat-number text-headline-md md:text-stat-number text-risk-very-low font-bold">5
                    </div>
                    <div class="font-caption text-caption text-text-secondary">Risk levels</div>
                </div>
                <div class="text-center">
                    <div class="font-stat-number text-headline-md md:text-stat-number text-primary-light font-bold">
                        0–100%</div>
                    <div class="font-caption text-caption text-text-secondary">Clear risk score</div>
                </div>
            </div>
        </section>

        <section class="relative max-w-7xl mx-auto px-margin py-space-xl lg:py-24 w-full">
            <div class="relative text-center max-w-2xl mx-auto mb-space-xl" data-aos="fade-up">
                <div
                    class="inline-flex px-space-md py-space-xs rounded-full bg-surface-container-high text-primary font-overline text-overline mb-space-xs">
                    HOW IT WORKS</div>
                <h2 class="font-headline-lg text-headline-md md:text-headline-lg text-text-primary font-bold">Three
                    steps to a clearer project</h2>
                <p class="font-body-md text-body-md text-text-secondary mt-space-xs">No spreadsheets. No guesswork.</p>
            </div>
            <div class="relative grid grid-cols-1 md:grid-cols-3 gap-space-lg">
                <div
                    class="hidden md:block absolute top-12 left-[16%] right-[16%] border-t-2 border-dashed border-primary-light/40">
                </div>
                <div data-aos="fade-up"
                    class="relative bg-surface rounded-lg p-space-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <span
                        class="absolute -top-2 right-space-md font-display text-headline-lg-mobile md:text-display text-primary-tint font-bold">1</span>
                    <div
                        class="relative w-12 h-12 rounded-full bg-primary-tint flex items-center justify-center text-primary mb-space-md">
                        <span class="material-symbols-outlined text-headline-md">edit_note</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">Rate
                        your project</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Answer a short set of
                        questions on labor, materials, budget, weather, and permits.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="150"
                    class="relative bg-surface rounded-lg p-space-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <span
                        class="absolute -top-2 right-space-md font-display text-headline-lg-mobile md:text-display text-secondary-tint font-bold">2</span>
                    <div
                        class="relative w-12 h-12 rounded-full bg-secondary-tint flex items-center justify-center text-secondary-dark mb-space-md">
                        <span class="material-symbols-outlined text-headline-md">analytics</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">Get
                        your risk score</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">See disruption and cost
                        overrun risk on a 0–100% scale, ranked by what matters most.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="300"
                    class="relative bg-surface rounded-lg p-space-lg shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <span
                        class="absolute -top-2 right-space-md font-display text-headline-lg-mobile md:text-display text-accent-tint font-bold">3</span>
                    <div
                        class="relative w-12 h-12 rounded-full bg-accent-tint flex items-center justify-center text-primary mb-space-md">
                        <span class="material-symbols-outlined text-headline-md">task_alt</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">Act
                        early</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Receive clear recommendations
                        on sourcing, scheduling, and resources.</p>
                </div>
            </div>
        </section>

        <section class="relative max-w-7xl mx-auto px-margin pb-space-xl lg:pb-24 w-full">
            <div class="text-center max-w-2xl mx-auto mb-space-xl" data-aos="fade-up">
                <div
                    class="inline-flex px-space-md py-space-xs rounded-full bg-surface-container-high text-primary font-overline text-overline mb-space-xs">
                    WHAT YOU GET</div>
                <h2 class="font-headline-lg text-headline-md md:text-headline-lg text-text-primary font-bold">
                    Everything you need to de-risk a build</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
                <div data-aos="fade-up"
                    class="md:col-span-2 relative overflow-hidden bg-gradient-to-br from-primary-dark via-primary-container to-primary rounded-lg p-space-lg lg:p-space-xl text-on-primary shadow-lg">
                    <div class="absolute -top-16 -right-16 w-64 h-64 bg-secondary-container/20 blur-3xl rounded-full">
                    </div>
                    <span class="material-symbols-outlined text-headline-lg text-secondary-container">event_busy</span>
                    <h3 class="font-headline-md text-headline-sm sm:text-headline-md font-bold mt-space-sm">Schedule
                        disruption forecast</h3>
                    <p class="font-body-md text-body-md text-primary-fixed mt-space-xs max-w-md">Know how labor,
                        supply, weather, and permits could push your timeline.</p>
                    <div class="flex flex-col gap-space-sm mt-space-lg max-w-md">
                        <div>
                            <div class="flex justify-between font-caption text-caption mb-space-xs"><span>Material
                                    supply</span><span>78%</span></div>
                            <div class="h-2 rounded-full bg-surface/20 overflow-hidden">
                                <div class="h-full rounded-full bg-secondary-container" style="width:78%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-caption text-caption mb-space-xs"><span>Weather &amp;
                                    site</span><span>55%</span></div>
                            <div class="h-2 rounded-full bg-surface/20 overflow-hidden">
                                <div class="h-full rounded-full bg-secondary-container" style="width:55%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-caption text-caption mb-space-xs">
                                <span>Permits</span><span>32%</span>
                            </div>
                            <div class="h-2 rounded-full bg-surface/20 overflow-hidden">
                                <div class="h-full rounded-full bg-secondary-container" style="width:32%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div data-aos="fade-up" data-aos-delay="150"
                    class="bg-surface rounded-lg p-space-lg shadow-sm hover:shadow-md transition-all duration-300">
                    <div
                        class="w-12 h-12 rounded-full bg-secondary-tint flex items-center justify-center text-secondary-dark mb-space-md">
                        <span class="material-symbols-outlined text-headline-md">trending_up</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">Cost
                        overrun alerts</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Spot price, design, and scope
                        risks before they hit your budget.</p>
                </div>
                <div data-aos="fade-up"
                    class="bg-surface rounded-lg p-space-lg shadow-sm hover:shadow-md transition-all duration-300">
                    <div
                        class="w-12 h-12 rounded-full bg-accent-tint flex items-center justify-center text-primary mb-space-md">
                        <span class="material-symbols-outlined text-headline-md">speed</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">Five
                        clear risk levels</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">From Very Low to Very High,
                        each with the action it calls for.</p>
                    <div class="grid grid-cols-5 gap-space-xs h-2 mt-space-md rounded-full overflow-hidden">
                        <div class="bg-risk-very-low"></div>
                        <div class="bg-risk-low"></div>
                        <div class="bg-risk-moderate"></div>
                        <div class="bg-risk-high"></div>
                        <div class="bg-risk-very-high"></div>
                    </div>
                </div>
                <div data-aos="fade-up" data-aos-delay="150"
                    class="md:col-span-2 bg-surface rounded-lg p-space-lg shadow-sm hover:shadow-md transition-all duration-300">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-space-lg">
                        <div class="flex-1">
                            <div
                                class="w-12 h-12 rounded-full bg-primary-tint flex items-center justify-center text-primary mb-space-md">
                                <span class="material-symbols-outlined text-headline-md">lightbulb</span>
                            </div>
                            <h3
                                class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">
                                Recommendations that fit</h3>
                            <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Practical next steps
                                matched to your project's biggest risks.</p>
                        </div>
                        <div class="flex flex-wrap gap-space-sm sm:max-w-xs">
                            <span
                                class="px-space-md py-space-xs rounded-full bg-primary-tint text-primary font-caption text-caption font-semibold">Alternative
                                sourcing</span>
                            <span
                                class="px-space-md py-space-xs rounded-full bg-secondary-tint text-secondary-dark font-caption text-caption font-semibold">Schedule
                                changes</span>
                            <span
                                class="px-space-md py-space-xs rounded-full bg-accent-tint text-primary font-caption text-caption font-semibold">Resource
                                planning</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative w-full bg-surface-container-low/60 backdrop-blur-sm py-space-xl lg:py-24">
            <div class="relative max-w-7xl mx-auto px-margin">
                <div class="text-center max-w-2xl mx-auto mb-space-xl" data-aos="fade-up">
                    <div
                        class="inline-flex px-space-md py-space-xs rounded-full bg-surface text-primary font-overline text-overline mb-space-xs shadow-sm">
                        LIVE DEMO</div>
                    <h2 class="font-headline-lg text-headline-md md:text-headline-lg text-text-primary font-bold">Try
                        it right now</h2>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Rate each area from 1 (low) to
                        5 (high) and watch your risk update.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">

                    <div class="lg:col-span-6 h-full flex flex-col bg-surface rounded-lg p-space-lg lg:p-space-xl shadow-lg"
                        data-aos="fade-right">
                        <div
                            class="grid grid-cols-2 gap-space-xs p-space-xs bg-surface-container-low rounded-full mb-space-md">
                            <button type="button" id="tabDisruption"
                                class="h-10 rounded-full font-label-md text-label-md transition-all">Disruption</button>
                            <button type="button" id="tabCost"
                                class="h-10 rounded-full font-label-md text-label-md transition-all">Cost
                                Overrun</button>
                        </div>
                        <div class="flex flex-col flex-1 justify-between gap-space-md" id="simSliders"></div>
                    </div>

                    <div class="lg:col-span-6 h-full flex flex-col bg-surface rounded-lg p-space-lg lg:p-space-xl shadow-lg"
                        data-aos="fade-left">
                        <div class="flex flex-col sm:flex-row items-center gap-space-lg mb-space-lg">
                            <div class="relative w-36 h-36 shrink-0 flex items-center justify-center">
                                <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                    <circle class="text-surface-container-highest" cx="50" cy="50"
                                        fill="none" r="42" stroke="currentColor" stroke-width="9"></circle>
                                    <circle id="simArc" class="text-risk-moderate transition-all duration-500"
                                        cx="50" cy="50" fill="none" r="42" stroke="currentColor"
                                        stroke-dasharray="263.89" stroke-dashoffset="105" stroke-linecap="round"
                                        stroke-width="9"></circle>
                                </svg>
                                <div
                                    class="absolute inset-0 flex items-center justify-center font-stat-number text-headline-md md:text-stat-number text-text-primary font-bold">
                                    <span id="simPct">60</span><span class="font-body-md text-body-md">%</span>
                                </div>
                            </div>
                            <div class="text-center sm:text-left">
                                <span
                                    class="inline-flex items-center px-space-sm py-space-xs rounded-full font-caption text-caption font-semibold bg-risk-moderate-tint text-risk-moderate"
                                    id="simChip">● Moderate</span>
                                <p class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary mt-space-sm"
                                    id="simInterp">Noticeable risk, mitigation recommended</p>
                            </div>
                        </div>

                        <div class="flex flex-col flex-1 justify-between gap-space-sm" id="simBars"></div>

                        <a class="mt-space-lg inline-flex w-full items-center justify-center gap-space-xs h-12 rounded-full font-label-md text-label-md text-on-primary bg-primary hover:bg-primary-dark shadow-md transition-all duration-200"
                            href="{{ route('register') }}">
                            <span>Get your full project report</span><span
                                class="material-symbols-outlined text-headline-sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative max-w-7xl mx-auto px-margin py-space-xl lg:py-24 w-full">
            <div class="text-center max-w-2xl mx-auto mb-space-xl" data-aos="fade-up">
                <div
                    class="inline-flex px-space-md py-space-xs rounded-full bg-surface-container-high text-primary font-overline text-overline mb-space-xs">
                    WHO IT'S FOR</div>
                <h2 class="font-headline-lg text-headline-md md:text-headline-lg text-text-primary font-bold">Built for
                    the people who build Laguna</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
                <div data-aos="zoom-in"
                    class="group bg-surface rounded-lg p-space-lg shadow-sm text-center hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div
                        class="w-14 h-14 mx-auto rounded-full bg-primary-tint group-hover:bg-primary flex items-center justify-center text-primary group-hover:text-on-primary mb-space-md transition-colors duration-300">
                        <span class="material-symbols-outlined text-headline-md">domain</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">
                        Contractors</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Spot bottlenecks and protect
                        your margins.</p>
                </div>
                <div data-aos="zoom-in" data-aos-delay="150"
                    class="group bg-surface rounded-lg p-space-lg shadow-sm text-center hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div
                        class="w-14 h-14 mx-auto rounded-full bg-secondary-tint group-hover:bg-secondary-dark flex items-center justify-center text-secondary-dark group-hover:text-on-primary mb-space-md transition-colors duration-300">
                        <span class="material-symbols-outlined text-headline-md">account_balance</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">LGUs
                        &amp; Agencies</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Plan realistic budgets,
                        timelines, and contingencies.</p>
                </div>
                <div data-aos="zoom-in" data-aos-delay="300"
                    class="group bg-surface rounded-lg p-space-lg shadow-sm text-center hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div
                        class="w-14 h-14 mx-auto rounded-full bg-accent-tint group-hover:bg-tertiary-container flex items-center justify-center text-primary group-hover:text-on-primary mb-space-md transition-colors duration-300">
                        <span class="material-symbols-outlined text-headline-md">engineering</span>
                    </div>
                    <h3 class="font-headline-sm text-body-lg sm:text-headline-sm font-semibold text-text-primary">
                        Engineers &amp; PMs</h3>
                    <p class="font-body-md text-body-md text-text-secondary mt-space-xs">Predict delays and allocate
                        resources with confidence.</p>
                </div>
            </div>
        </section>

        <section class="relative max-w-7xl mx-auto px-margin pb-space-xl lg:pb-24 w-full">
            <div data-aos="fade-up"
                class="relative bg-gradient-to-br from-primary-dark via-primary-container to-primary rounded-xl p-space-xl lg:p-20 overflow-hidden shadow-2xl text-on-primary">

                <div class="relative z-10 max-w-2xl mx-auto text-center flex flex-col items-center gap-space-md">
                    <h2
                        class="font-display text-headline-lg-mobile md:text-display text-on-primary font-bold lg:text-[40px] lg:leading-[48px]">
                        Build with confidence. Start with OptiBuild.</h2>
                    <p class="font-body-lg text-body-md sm:text-body-lg text-primary-fixed">Create your free account
                        and assess your first project today.</p>
                    <a class="inline-flex items-center justify-center gap-space-xs h-12 px-space-xl rounded-full font-label-md text-label-md text-on-secondary-fixed bg-gradient-to-r from-secondary-fixed via-secondary-container to-secondary-fixed ob-shimmer shadow-md transition-all duration-200 hover:-translate-y-0.5 font-semibold"
                        href="{{ route('register') }}">
                        <span>Create Free Account</span><span
                            class="material-symbols-outlined text-headline-sm">how_to_reg</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative w-full bg-surface/80 backdrop-blur-md">
        <div
            class="max-w-7xl mx-auto px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-sm text-text-muted font-caption text-caption">
            <img src="{{ asset('assets/images/logo.png') }}" alt="OptiBuild" class="h-10 w-auto" />
            <p>© 2026 OptiBuild. All rights reserved..</p>
        </div>
    </footer>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('/js/landing/data.js') }}"></script>
</body>

</html>
