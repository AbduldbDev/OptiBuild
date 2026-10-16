@extends('Auth.partials.app')

@section('content')
    <main
        class="w-full min-h-screen pt-20 lg:pt-16 flex flex-col justify-center items-center px-3 sm:px-margin-mobile py-space-md lg:py-space-xl">
        <div class="flex flex-col w-full">
            <div class="w-full max-w-6xl mx-auto my-auto">
                <div
                    class="w-full grid grid-cols-1 lg:grid-cols-12 rounded-lg overflow-hidden shadow-xl border border-border bg-surface">

                    @include('Auth.partials.brand-panel')

                    <div
                        class="lg:col-span-7 bg-surface p-space-md sm:p-space-lg lg:p-space-xl flex flex-col justify-center">

                        <div class="w-full max-w-lg mx-auto flex flex-col">
                            <div class="flex ">
                                <img src="{{ asset('assets/images/logo.png') }}" class="w-fit h-20 object-contain pb-5  ">
                            </div>
                            <div
                                class="flex items-center w-full sm:w-auto p-1 rounded-full bg-surface-container-low mb-space-md sm:mb-space-lg self-center sm:self-start">
                                <a href="{{ url('/login') }}"
                                    class="flex-1 sm:flex-none text-center px-space-md sm:px-space-lg py-2 rounded-full font-label-md text-[13px] transition-all text-text-secondary hover:text-on-surface">
                                    Sign In
                                </a>
                                <a href="{{ url('/register') }}"
                                    class="flex-1 sm:flex-none text-center px-space-md sm:px-space-lg py-2 rounded-full font-label-md text-[13px] transition-all shadow-sm bg-primary text-on-primary">
                                    Create Account
                                </a>
                            </div>

                            <div class="mb-space-md">
                                <h2 class="font-headline-md text-xl sm:text-headline-md text-text-primary tracking-tight">
                                    Register Account
                                </h2>
                                <p class="font-body-md text-[13px] text-text-secondary mt-1 leading-snug">
                                    Join the empirical risk intelligence network for civil infrastructure in Laguna.
                                </p>
                            </div>


                            <form class="flex flex-col gap-space-md" method="POST" action="{{ route('register') }}">
                                @csrf

                                @if ($errors->any())
                                    <div
                                        class="p-space-sm rounded-lg bg-error-container text-on-error-container font-caption text-xs">
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-[13px] text-text-primary" for="reg-fullname">Full
                                        Name</label>
                                    <div class="relative flex items-center">
                                        <span
                                            class="material-symbols-outlined absolute left-3 text-text-muted text-[18px]">badge</span>
                                        <input
                                            class="w-full h-10 pl-10 pr-4 rounded-lg bg-surface-container-lowest border border-border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                            id="reg-fullname" name="name" value="{{ old('name') }}"
                                            placeholder="e.g. Engr. John Doe" required type="text" />
                                    </div>
                                </div>

                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-[13px] text-text-primary" for="reg-email">Email
                                        Address</label>
                                    <div class="relative flex items-center">
                                        <span
                                            class="material-symbols-outlined absolute left-3 text-text-muted text-[18px]">mail</span>
                                        <input
                                            class="w-full h-10 pl-10 pr-4 rounded-lg bg-surface-container-lowest border border-border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                            id="reg-email" name="email" value="{{ old('email') }}"
                                            placeholder="e.g. johndoe@laguna.gov.ph" required type="email" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md sm:gap-space-sm">
                                    <div class="flex flex-col gap-space-xs">
                                        <label class="font-label-md text-[13px] text-text-primary" for="reg-role">Functional
                                            Role</label>
                                        <div class="relative">
                                            <select
                                                class="w-full h-10 pl-3 pr-9 appearance-none rounded-lg bg-surface-container-lowest border border-border text-text-primary font-body-md text-[13px] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                                id="reg-role" name="functional_role">
                                                <option value="Project Stakeholder" @selected(old('functional_role') === 'Project Stakeholder')>Project
                                                    Stakeholder
                                                </option>
                                                <option value="Technical Evaluator / Auditor" @selected(old('functional_role') === 'Technical Evaluator / Auditor')>
                                                    Technical Evaluator / Auditor</option>
                                                <option value="Municipal Engineering Office (LGU)"
                                                    @selected(old('functional_role') === 'Municipal Engineering Office (LGU)')>Municipal Engineering
                                                    Office (LGU)</option>

                                            </select>
                                            <span
                                                class="material-symbols-outlined absolute right-3 top-2.5 text-text-muted pointer-events-none text-[18px]">expand_more</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-space-xs">
                                        <label class="font-label-md text-[13px] text-text-primary"
                                            for="reg-designation">Designation</label>
                                        <div class="relative">
                                            <select
                                                class="w-full h-10 pl-3 pr-9 appearance-none rounded-lg bg-surface-container-lowest border border-border text-text-primary font-body-md text-[13px] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                                id="reg-designation" name="designation">
                                                <option value="Civil Engineer" @selected(old('designation') === 'Civil Engineer')>Civil Engineer
                                                </option>
                                                <option value="Licensed Contractor / PCAB" @selected(old('designation') === 'Licensed Contractor / PCAB')>
                                                    Licensed Contractor / PCAB</option>
                                                <option value="Project Manager" @selected(old('designation') === 'Project Manager')>Project Manager
                                                </option>
                                                <option value="Site / QA Engineer" @selected(old('designation') === 'Site / QA Engineer')>Site / QA
                                                    Engineer
                                                </option>
                                                <option value="Municipal Planning Officer" @selected(old('designation') === 'Municipal Planning Officer')>
                                                    Municipal Planning
                                                    Officer</option>
                                            </select>
                                            <span
                                                class="material-symbols-outlined absolute right-3 top-2.5 text-text-muted pointer-events-none text-[18px]">engineering</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md sm:gap-space-sm">
                                    <div class="flex flex-col gap-space-xs">
                                        <label class="font-label-md text-[13px] text-text-primary" for="reg-password">Create
                                            Password</label>
                                        <input
                                            class="w-full h-10 px-3 rounded-lg bg-surface-container-lowest border border-border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                            id="reg-password" name="password" placeholder="Min 8 characters" required
                                            minlength="8" type="password" />
                                    </div>
                                    <div class="flex flex-col gap-space-xs">
                                        <label class="font-label-md text-[13px] text-text-primary"
                                            for="reg-confirm-password">Confirm Password</label>
                                        <input
                                            class="w-full h-10 px-3 rounded-lg bg-surface-container-lowest border border-border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                            id="reg-confirm-password" name="password_confirmation"
                                            placeholder="Match password" required type="password" />
                                    </div>
                                </div>

                                <div class="p-space-sm rounded-sm bg-surface-container-low flex items-start gap-space-sm">
                                    <input
                                        class="mt-0.5 w-4 h-4 shrink-0 rounded text-primary border-border focus:ring-1 focus:ring-primary focus:ring-offset-0 cursor-pointer"
                                        id="reg-consent" name="consent" required type="checkbox" />
                                    <label
                                        class="font-caption text-[11px] sm:text-xs text-text-secondary leading-snug cursor-pointer select-none"
                                        for="reg-consent">
                                        I agree to the
                                        <span class="text-primary font-semibold">Informed Consent &amp; Data Privacy
                                            Protocol</span>. I understand that project baseline metrics submitted are
                                        anonymized, kept strictly confidential, and used solely for risk assessment and
                                        decision-support computations in Laguna Province.
                                    </label>
                                </div>

                                <button
                                    class="w-full h-10 sm:h-11 mt-space-xs rounded-full bg-linear-to-r from-secondary to-secondary-dark text-on-primary font-label-md text-[13px] shadow-md hover:brightness-105 transition-all flex items-center justify-center gap-space-sm group"
                                    type="submit">
                                    <span>Create OptiBuild Account</span>
                                    <span
                                        class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">check_circle</span>
                                </button>

                                <p class="text-center font-body-md text-xs sm:text-[13px] text-text-secondary">
                                    Already have an account?
                                    <a href="{{ url('/login') }}"
                                        class="text-primary-light font-medium hover:underline">Sign in</a>
                                </p>
                            </form>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
