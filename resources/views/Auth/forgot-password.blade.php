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
                        <div class="w-full max-w-md mx-auto flex flex-col">
                            <img src="{{ asset('assets/images/logo.png') }}" class="w-fit h-20 object-contain pb-5">

                            <!-- Back -->
                            <a href="{{ url('/login') }}"
                                class="inline-flex items-center gap-1 self-start mb-space-lg font-caption text-xs text-text-secondary hover:text-text-primary transition-colors">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                                Back to Sign In
                            </a>

                            <!-- Icon -->
                            <div class="w-12 h-12 rounded-lg bg-primary-tint flex items-center justify-center mb-space-md">
                                <span class="material-symbols-outlined text-[24px] text-primary">lock_reset</span>
                            </div>

                            <div class="mb-space-lg">
                                <h2 class="font-headline-md text-xl sm:text-headline-md text-text-primary tracking-tight">
                                    Forgot your password?
                                </h2>
                                <p class="font-body-md text-[13px] text-text-secondary mt-1 leading-snug">
                                    Enter the email linked to your account and we’ll send you a link to reset your password.
                                </p>
                            </div>

                            @if (session('status'))
                                <div
                                    class="mb-space-md p-space-sm rounded-lg bg-risk-very-low-tint text-risk-very-low font-caption text-xs flex items-start gap-2">
                                    <span class="material-symbols-outlined text-[16px] shrink-0">check_circle</span>
                                    <span>{{ session('status') }}</span>
                                </div>
                            @endif

                            <form class="flex flex-col gap-space-md" method="POST" action="{{ url('/forgot-password') }}">
                                @csrf

                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-[13px] text-text-primary" for="fp-email">Email</label>
                                    <div class="relative flex items-center">
                                        <span
                                            class="material-symbols-outlined absolute left-3 text-[18px] @error('email') text-error @else text-text-muted @enderror">alternate_email</span>
                                        <input
                                            class="w-full h-10 pl-10 pr-4 rounded-lg bg-surface-container-lowest border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:ring-1 transition-colors @error('email') border-error focus:border-error focus:ring-error @else border-border focus:border-primary focus:ring-primary @enderror"
                                            id="fp-email" name="email" value="{{ old('email') }}"
                                            placeholder="e.g. engr.johndoe@laguna.gov.ph" required autofocus type="email"
                                            @error('email') aria-invalid="true" aria-describedby="fp-email-error" @enderror />
                                    </div>
                                    @error('email')
                                        <p id="fp-email-error" class="flex items-center gap-1 font-caption text-xs text-error">
                                            <span class="material-symbols-outlined text-[14px]">error</span>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <button
                                    class="w-full h-10 sm:h-11 mt-space-xs rounded-full bg-linear-to-r from-primary to-primary-light text-on-primary font-label-md text-[13px] shadow-md hover:from-primary-dark hover:to-primary transition-all flex items-center justify-center gap-space-sm group"
                                    type="submit">
                                    <span>Send Reset Link</span>
                                    <span
                                        class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">send</span>
                                </button>

                                <p class="text-center font-body-md text-xs sm:text-[13px] text-text-secondary">
                                    Remembered it?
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
