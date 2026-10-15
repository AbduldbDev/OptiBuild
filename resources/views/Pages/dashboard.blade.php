@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-xl">
        <!-- 1. Top Header Area -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <span class="font-overline text-overline uppercase tracking-widest text-text-muted">Civil Engineering
                        Oversight
                        Portal</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-border"></span>

                </div>
                <h1 class="font-headline-lg text-headline-lg text-primary-container tracking-tight font-bold">
                    Welcome, Engr. Dela Cruz
                </h1>
                <p class="font-body-lg text-body-lg text-text-secondary">
                    Your projects, risk assessments, and
                    recommendations at a glance.
                </p>
            </div>
            <!-- Top Right Status Chip -->
            <div class="flex items-center gap-3">
                <div
                    class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-surface shadow-sm text-text-secondary text-caption font-caption">
                    <span class="material-symbols-outlined text-[16px] text-text-muted">schedule</span>
                    <span>Updated 12m ago</span>
                </div>
            </div>
        </div>
        <!-- 2. Hero CTA Card (Outsource Direct Reference Layout) -->
        <div
            class="relative overflow-hidden bg-surface rounded-[20px] p-space-lg md:p-space-xl shadow-[0_4px_24px_rgba(23,69,121,0.06)] flex flex-col md:flex-row items-start md:items-center justify-between gap-space-lg">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-primary-tint/50 rounded-full blur-3xl pointer-events-none">
            </div>
            <div class="flex flex-col max-w-2xl z-10">
                <div
                    class="inline-flex items-center gap-2 mb-space-xs text-primary-light font-overline text-overline uppercase">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Standard Operating Procedures 1 &amp; 2
                        Active</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-text-primary tracking-tight font-bold mb-1">
                    Ready to assess a project?
                </h2>
                <p class="font-body-md text-body-md text-text-secondary">
                    Enter project conditions and evaluate
                    disruption &amp; cost overrun risk levels in
                    minutes with calibrated Laguna engineering
                    indices.
                </p>
            </div>
            <div class="flex items-center gap-space-sm z-10 shrink-0 w-full sm:w-auto">
                <button
                    class="group flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-primary-container via-primary-light to-primary-container text-on-primary font-label-md text-label-md shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.99] transition-all w-full sm:w-auto"
                    type="button">
                    <span
                        class="material-symbols-outlined text-[20px] transition-transform group-hover:rotate-90">add_circle</span>
                    <span>Start new assessment</span>
                </button>
            </div>
        </div>



        <div class="flex flex-col gap-space-md">
            <div class="flex items-center justify-between">
                <div class="flex flex-col">
                    <h2 class="font-headline-md text-headline-md text-text-primary font-bold">
                        Recent Project Assessments
                    </h2>
                    <span class="font-caption text-caption text-text-muted">Calibrated under Laguna Province risk
                        weights</span>
                </div>
                <a class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-primary-container font-label-md text-label-md font-semibold transition-colors"
                    href="#">
                    <span>View all projects</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden">
                <!-- Desktop Table View -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-surface-container-low text-text-muted font-overline text-overline uppercase tracking-wider">
                                <th class="py-4 px-6">
                                    Project &amp; Location
                                </th>
                                <th class="py-4 px-4">Type</th>
                                <th class="py-4 px-4">
                                    Disruption Risk
                                </th>
                                <th class="py-4 px-4">
                                    Cost Overrun Risk
                                </th>
                                <th class="py-4 px-4">
                                    Overall Risk
                                </th>
                                <th class="py-4 px-4">
                                    Last Assessed
                                </th>
                                <th class="py-4 px-6 text-right">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/60 font-body-md text-body-md">
                            <!-- Row 1 -->
                            <tr class="hover:bg-bg-app transition-colors group">
                                <td class="py-4 px-6">
                                    <div class="flex flex-col">
                                        <span
                                            class="font-label-md text-label-md text-text-primary font-bold group-hover:text-primary-light transition-colors">
                                            Calamba Resettlement
                                            Housing Ph 2
                                        </span>
                                        <span
                                            class="font-caption text-caption text-text-muted flex items-center gap-1 mt-0.5">
                                            <span class="material-symbols-outlined text-[14px]">pin_drop</span>
                                            Calamba City, Laguna
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="px-3 py-1 rounded-full bg-primary-tint text-primary-container font-caption text-caption font-semibold">
                                        Housing
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">68.2%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-high-tint text-risk-high font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-high"></span>
                                            High
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">74.0%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-high-tint text-risk-high font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-high"></span>
                                            High
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-risk-high-tint text-risk-high font-caption text-caption font-bold">
                                        High Risk (0.71)
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-caption text-caption text-text-muted">
                                    Oct 24, 2024
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface hover:bg-primary-tint text-primary-light font-label-md text-label-md font-semibold transition-colors shadow-sm"
                                        href="#">
                                        <span>View Results</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </td>
                            </tr>
                            <!-- Row 2 -->
                            <tr class="hover:bg-bg-app transition-colors group">
                                <td class="py-4 px-6">
                                    <div class="flex flex-col">
                                        <span
                                            class="font-label-md text-label-md text-text-primary font-bold group-hover:text-primary-light transition-colors">
                                            Santa Rosa LGU
                                            Drainage &amp; Road
                                            Expansion
                                        </span>
                                        <span
                                            class="font-caption text-caption text-text-muted flex items-center gap-1 mt-0.5">
                                            <span class="material-symbols-outlined text-[14px]">pin_drop</span>
                                            Santa Rosa, Laguna
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="px-3 py-1 rounded-full bg-surface-container text-text-primary font-caption text-caption font-semibold">
                                        Infrastructure
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">31.5%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-low-tint text-risk-low font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-low"></span>
                                            Low
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">45.2%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-moderate-tint text-risk-moderate font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-moderate"></span>
                                            Moderate
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-risk-moderate-tint text-risk-moderate font-caption text-caption font-bold">
                                        Moderate (0.38)
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-caption text-caption text-text-muted">
                                    Oct 21, 2024
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface hover:bg-primary-tint text-primary-light font-label-md text-label-md font-semibold transition-colors shadow-sm"
                                        href="#">
                                        <span>View Results</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </td>
                            </tr>
                            <!-- Row 3 -->
                            <tr class="hover:bg-bg-app transition-colors group">
                                <td class="py-4 px-6">
                                    <div class="flex flex-col">
                                        <span
                                            class="font-label-md text-label-md text-text-primary font-bold group-hover:text-primary-light transition-colors">
                                            San Pedro Socialized
                                            Housing
                                        </span>
                                        <span
                                            class="font-caption text-caption text-text-muted flex items-center gap-1 mt-0.5">
                                            <span class="material-symbols-outlined text-[14px]">pin_drop</span>
                                            San Pedro, Laguna
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="px-3 py-1 rounded-full bg-primary-tint text-primary-container font-caption text-caption font-semibold">
                                        Housing
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">22.4%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-very-low-tint text-risk-very-low font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-very-low"></span>
                                            Very Low
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">28.9%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-very-low-tint text-risk-very-low font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-very-low"></span>
                                            Very Low
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-risk-very-low-tint text-risk-very-low font-caption text-caption font-bold">
                                        Low Risk (0.25)
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-caption text-caption text-text-muted">
                                    Oct 18, 2024
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface hover:bg-primary-tint text-primary-light font-label-md text-label-md font-semibold transition-colors shadow-sm"
                                        href="#">
                                        <span>View Results</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </td>
                            </tr>
                            <!-- Row 4 -->
                            <tr class="hover:bg-bg-app transition-colors group">
                                <td class="py-4 px-6">
                                    <div class="flex flex-col">
                                        <span
                                            class="font-label-md text-label-md text-text-primary font-bold group-hover:text-primary-light transition-colors">
                                            Los Baños
                                            Eco-Tourism Access
                                            Road
                                        </span>
                                        <span
                                            class="font-caption text-caption text-text-muted flex items-center gap-1 mt-0.5">
                                            <span class="material-symbols-outlined text-[14px]">pin_drop</span>
                                            Los Baños, Laguna
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="px-3 py-1 rounded-full bg-surface-container text-text-primary font-caption text-caption font-semibold">
                                        Infrastructure
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">54.0%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-moderate-tint text-risk-moderate font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-moderate"></span>
                                            Moderate
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-text-primary">62.1%</span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-risk-high-tint text-risk-high font-caption text-caption font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-risk-high"></span>
                                            High
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-risk-moderate-tint text-risk-moderate font-caption text-caption font-bold">
                                        Moderate (0.58)
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-caption text-caption text-text-muted">
                                    Oct 14, 2024
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface hover:bg-primary-tint text-primary-light font-label-md text-label-md font-semibold transition-colors shadow-sm"
                                        href="#">
                                        <span>View Results</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
