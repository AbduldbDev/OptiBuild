@extends('Auth.partials.app')

@section('content')
    @php
        $token = $token ?? request()->route('token');
        $email = $email ?? request('email', old('email'));
    @endphp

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

                            <!-- Icon -->
                            <div class="w-12 h-12 rounded-lg bg-primary-tint flex items-center justify-center mb-space-md">
                                <span class="material-symbols-outlined text-[24px] text-primary">password</span>
                            </div>

                            <div class="mb-space-lg">
                                <h2 class="font-headline-md text-xl sm:text-headline-md text-text-primary tracking-tight">
                                    Set a new password
                                </h2>
                                <p class="font-body-md text-[13px] text-text-secondary mt-1 leading-snug">
                                    @if ($email)
                                        Choose a new password for <span
                                            class="font-medium text-text-primary">{{ $email }}</span>.
                                    @else
                                        Choose a new password for your account.
                                    @endif
                                </p>
                            </div>

                            <form class="flex flex-col gap-space-md" method="POST" action="{{ url('/reset-password') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}" />

                                <!-- Email (shown only if not supplied by the link) -->
                                @if ($email)
                                    <input type="hidden" name="email" value="{{ $email }}" />
                                    @error('email')
                                        <p class="flex items-center gap-1 font-caption text-xs text-error">
                                            <span class="material-symbols-outlined text-[14px]">error</span>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                @else
                                    <div class="flex flex-col gap-space-xs">
                                        <label class="font-label-md text-[13px] text-text-primary"
                                            for="rp-email">Email</label>
                                        <div class="relative flex items-center">
                                            <span
                                                class="material-symbols-outlined absolute left-3 text-[18px] @error('email') text-error @else text-text-muted @enderror">alternate_email</span>
                                            <input
                                                class="w-full h-10 pl-10 pr-4 rounded-lg bg-surface-container-lowest border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:ring-1 transition-colors @error('email') border-error focus:border-error focus:ring-error @else border-border focus:border-primary focus:ring-primary @enderror"
                                                id="rp-email" name="email" value="{{ old('email') }}" required
                                                type="email" />
                                        </div>
                                        @error('email')
                                            <p class="flex items-center gap-1 font-caption text-xs text-error">
                                                <span class="material-symbols-outlined text-[14px]">error</span>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                @endif

                                <!-- New password -->
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-[13px] text-text-primary" for="rp-password">New
                                        Password</label>
                                    <div class="relative flex items-center">
                                        <span
                                            class="material-symbols-outlined absolute left-3 text-[18px] @error('password') text-error @else text-text-muted @enderror">lock</span>
                                        <input
                                            class="w-full h-10 pl-10 pr-10 rounded-lg bg-surface-container-lowest border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:ring-1 transition-colors @error('password') border-error focus:border-error focus:ring-error @else border-border focus:border-primary focus:ring-primary @enderror"
                                            id="rp-password" name="password" placeholder="Min 8 characters" required
                                            minlength="8" autofocus type="password"
                                            @error('password') aria-invalid="true" aria-describedby="rp-password-error" @enderror />
                                        <button
                                            class="absolute right-3 text-text-muted hover:text-text-primary transition-colors flex items-center justify-center"
                                            onclick="togglePasswordVisibility('rp-password', 'rp-icon-1')" type="button">
                                            <span class="material-symbols-outlined text-[18px]"
                                                id="rp-icon-1">visibility</span>
                                        </button>
                                    </div>
                                    @error('password')
                                        <p id="rp-password-error"
                                            class="flex items-center gap-1 font-caption text-xs text-error">
                                            <span class="material-symbols-outlined text-[14px]">error</span>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <!-- Confirm password -->
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-label-md text-[13px] text-text-primary" for="rp-confirm">Confirm
                                        Password</label>
                                    <div class="relative flex items-center">
                                        <span class="material-symbols-outlined absolute left-3 text-text-muted text-[18px]"
                                            id="rp-confirm-lead">lock</span>
                                        <input
                                            class="w-full h-10 pl-10 pr-10 rounded-lg bg-surface-container-lowest border border-border text-text-primary placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px] focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                            id="rp-confirm" name="password_confirmation" placeholder="Re-enter password"
                                            required type="password" />
                                        <button
                                            class="absolute right-3 text-text-muted hover:text-text-primary transition-colors flex items-center justify-center"
                                            onclick="togglePasswordVisibility('rp-confirm', 'rp-icon-2')" type="button">
                                            <span class="material-symbols-outlined text-[18px]"
                                                id="rp-icon-2">visibility</span>
                                        </button>
                                    </div>
                                    <p id="rp-match-error"
                                        class="hidden items-center gap-1 font-caption text-xs text-error">
                                        <span class="material-symbols-outlined text-[14px]">error</span>
                                        Passwords do not match.
                                    </p>
                                </div>

                                <button
                                    class="w-full h-10 sm:h-11 mt-space-xs rounded-full bg-linear-to-r from-primary to-primary-light text-on-primary font-label-md text-[13px] shadow-md hover:from-primary-dark hover:to-primary transition-all flex items-center justify-center gap-space-sm group"
                                    type="submit">
                                    <span>Reset Password</span>
                                    <span
                                        class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">check</span>
                                </button>

                                <p class="text-center font-body-md text-xs sm:text-[13px] text-text-secondary">
                                    <a href="{{ url('/login') }}"
                                        class="text-primary-light font-medium hover:underline">Back to Sign In</a>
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

                // Live "passwords match" check on the confirm field
                (function() {
                    const pw = document.getElementById('rp-password');
                    const cf = document.getElementById('rp-confirm');
                    const msg = document.getElementById('rp-match-error');
                    const lead = document.getElementById('rp-confirm-lead');
                    const okClasses = ['border-border', 'focus:border-primary', 'focus:ring-primary'];
                    const badClasses = ['border-error', 'focus:border-error', 'focus:ring-error'];

                    function check() {
                        const bad = cf.value.length > 0 && cf.value !== pw.value;
                        msg.classList.toggle('hidden', !bad);
                        msg.classList.toggle('flex', bad);
                        cf.classList.remove(...(bad ? okClasses : badClasses));
                        cf.classList.add(...(bad ? badClasses : okClasses));
                        lead.classList.toggle('text-error', bad);
                        lead.classList.toggle('text-text-muted', !bad);
                    }
                    pw.addEventListener('input', check);
                    cf.addEventListener('input', check);
                })();
            </script>
        </div>
    </main>
@endsection
