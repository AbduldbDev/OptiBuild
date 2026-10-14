@extends('Auth.partials.app')

@section('content')
    <main
        class="w-full min-h-screen pt-20 lg:pt-16 flex flex-col justify-center items-center px-3 sm:px-margin-mobile py-space-md lg:py-space-xl">
        <div class="flex flex-col w-full">
            <div class="w-full max-w-6xl mx-auto my-auto">
                <div data-aos="fade-up" data-aos-duration="800"
                    class="w-full grid grid-cols-1 lg:grid-cols-12 rounded-lg overflow-hidden shadow-xl border border-border bg-surface">

                    @include('Auth.partials.brand-panel')

                    <div
                        class="lg:col-span-7 bg-surface p-space-md sm:p-space-lg lg:p-space-xl flex flex-col justify-center">
                        <div class="w-full max-w-lg mx-auto flex flex-col">
                            <img data-aos="fade-down" src="{{ asset('assets/images/logo.png') }}"
                                class="w-fit h-20 object-contain pb-5 flex-end ">

                            <div data-aos="fade-up" data-aos-delay="100"
                                class="flex items-center w-full sm:w-auto p-1 rounded-full bg-surface-container-low mb-space-md sm:mb-space-lg self-center sm:self-start">
                                <a href="{{ url('/login') }}"
                                    class="flex-1 sm:flex-none text-center px-space-md sm:px-space-lg py-2 rounded-full font-label-md text-[13px] transition-all shadow-sm bg-primary text-on-primary">
                                    Sign In
                                </a>
                                <a href="{{ url('/register') }}"
                                    class="flex-1 sm:flex-none text-center px-space-md sm:px-space-lg py-2 rounded-full font-label-md text-[13px] transition-all text-text-secondary hover:text-on-surface">
                                    Create Account
                                </a>
                            </div>

                            <div data-aos="fade-up" data-aos-delay="150" class="mb-space-md">
                                <h2 class="font-headline-md text-xl sm:text-headline-md text-text-primary tracking-tight">
                                    Welcome back to OptiBuild
                                </h2>
                                <p class="font-body-md text-[13px] text-text-secondary mt-1 leading-snug">
                                    Enter your provincial institutional credentials to access predictive dashboards.
                                </p>
                            </div>

                            <button data-aos="fade-up" data-aos-delay="200"
                                class="w-full h-10 sm:h-11 flex items-center justify-center gap-space-sm rounded-full bg-surface-container-lowest hover:bg-surface-container-low border border-border transition-all shadow-sm group"
                                type="button">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" viewbox="0 0 24 24">
                                    <path
                                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                        fill="#4285F4"></path>
                                    <path
                                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                        fill="#34A853"></path>
                                    <path
                                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"
                                        fill="#FBBC05"></path>
                                    <path
                                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"
                                        fill="#EA4335"></path>
                                </svg>
                                <span
                                    class="font-label-md text-[13px] text-text-primary group-hover:text-primary transition-colors">Continue
                                    with Google</span>
                            </button>

                            <div data-aos="fade-in" data-aos-delay="250" class="relative flex py-space-md items-center">
                                <div class="grow bg-surface-container-highest h-px"></div>
                                <span
                                    class="shrink mx-space-sm font-caption text-[11px] sm:text-caption text-text-muted text-center">or
                                    continue
                                    with institutional email</span>
                                <div class="grow bg-surface-container-highest h-px"></div>
                            </div>

                            <form class="flex flex-col gap-space-md" method="POST" action="{{ url('/login') }}">
                                @csrf

                                {{-- Fallback banner: only for errors not tied to a specific field --}}
                                @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                                    <div data-aos="fade-in"
                                        class="p-space-sm rounded-lg bg-error-container text-on-error-container font-caption text-xs">
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                <!-- Email -->
                                <div data-aos="fade-up" data-aos-delay="300" class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-[13px] text-text-primary"
                                        for="login-email">Email</label>
                                    <div class="relative flex items-center">
                                        <span
                                            class="material-symbols-outlined absolute left-3 text-[18px] @error('email') text-error @else text-text-muted @enderror">alternate_email</span>
                                        <input
                                            class="w-full h-10 pl-10 pr-4 rounded-lg bg-surface-container-lowest border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:ring-1 transition-colors @error('email') border-error focus:border-error focus:ring-error @else border-border focus:border-primary focus:ring-primary @enderror"
                                            id="login-email" name="email" value="{{ old('email') }}"
                                            placeholder="e.g. engr.johndoe@laguna.gov.ph" required type="email"
                                            @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror />
                                    </div>
                                    @error('email')
                                        <p id="login-email-error"
                                            class="pl-3 flex items-center gap-1 font-caption text-xs text-error">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div data-aos="fade-up" data-aos-delay="400" class="flex flex-col gap-space-xs">
                                    <div class="flex items-center justify-between">
                                        <label class="font-label-md text-[13px] text-text-primary" for="login-password">
                                            Password</label>
                                        <a class="font-caption text-xs text-primary-light hover:underline"
                                            href="{{ route('ShowForgotPassword') }}">Forgot Password?</a>
                                    </div>
                                    <div class="relative flex items-center">
                                        <span
                                            class="material-symbols-outlined absolute left-3 text-[18px] @error('password') @else text-text-muted @enderror">lock</span>
                                        <input
                                            class="w-full h-10 pl-10 pr-10 rounded-lg bg-surface-container-lowest border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:ring-1 transition-colors @error('password') border-error focus:border-error focus:ring-error @else border-border focus:border-primary focus:ring-primary @enderror"
                                            id="login-password" name="password" placeholder="••••••••••" required
                                            type="password"
                                            @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror />
                                        <button
                                            class="absolute right-3 text-text-muted hover:text-text-primary transition-colors flex items-center justify-center"
                                            onclick="togglePasswordVisibility('login-password', 'pwd-toggle-icon')"
                                            type="button">
                                            <span class="material-symbols-outlined text-[18px]"
                                                id="pwd-toggle-icon">visibility</span>
                                        </button>
                                    </div>
                                    @error('password')
                                        <p id="login-password-error"
                                            class="flex items-center gap-1 font-caption text-xs text-error">
                                            <span class="material-symbols-outlined text-[14px]">error</span>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div data-aos="fade-up" data-aos-delay="450"
                                    class="flex flex-wrap items-center justify-between gap-2 py-1">
                                    <label class="flex items-center gap-space-sm cursor-pointer select-none">
                                        <input checked name="remember"
                                            class="w-4 h-4 rounded text-primary border-border focus:ring-1 focus:ring-primary focus:ring-offset-0 bg-surface-container-lowest"
                                            type="checkbox" />
                                        <span class="font-body-md text-xs sm:text-[13px] text-text-secondary">Remember me
                                            for 30 days</span>
                                    </label>
                                </div>

                                <button data-aos="zoom-in" data-aos-delay="500"
                                    class="w-full h-10 sm:h-11 mt-space-xs rounded-full bg-linear-to-r from-primary to-primary-light text-on-primary font-label-md text-[13px] shadow-md hover:from-primary-dark hover:to-primary transition-all flex items-center justify-center gap-space-sm group"
                                    type="submit">
                                    <span>Sign In to OptiBuild </span>
                                    <span
                                        class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                                </button>

                                <p data-aos="fade-in" data-aos-delay="600"
                                    class="text-center font-body-md text-xs sm:text-[13px] text-text-secondary">
                                    New to OptiBuild?
                                    <a href="{{ url('/register') }}"
                                        class="text-primary-light font-medium hover:underline">Create an account</a>
                                </p>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <script>
                function togglePasswordVisibility(fieldId, iconId) {
                    const input = document.getElementById(fieldId);
                    const icon = document.getElementById(iconId);
                    if (input.type === "password") {
                        input.type = "text";
                        icon.textContent = "visibility_off";
                    } else {
                        input.type = "password";
                        icon.textContent = "visibility";
                    }
                }
            </script>
        </div>
    </main>
@endsection