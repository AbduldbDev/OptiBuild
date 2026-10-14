@extends('Auth.partials.app')

@section('content')
    @php
        $email = $email ?? (session('otp_email') ?? old('email', ''));
        $masked = '';
        if (str_contains($email, '@')) {
            [$local, $domain] = explode('@', $email, 2);
            $len = strlen($local);
            $maskedLocal =
                $len <= 3
                    ? substr($local, 0, 1) . str_repeat('*', max($len - 1, 0))
                    : substr($local, 0, 2) . str_repeat('*', $len - 3) . substr($local, -1);
            $masked = $maskedLocal . '@' . $domain;
        }
    @endphp

    <main
        class="w-full min-h-screen pt-20 lg:pt-16 flex flex-col justify-center items-center px-3 sm:px-margin-mobile py-space-md lg:py-space-xl">
        <div class="flex flex-col w-full">
            <div class="w-full max-w-6xl mx-auto my-auto">
                 <div class="w-full grid grid-cols-1 lg:grid-cols-12 rounded-lg overflow-hidden shadow-xl border border-border bg-surface">

                    @include('Auth.partials.brand-panel')

                    <div
                        class="lg:col-span-7 bg-surface p-space-md sm:p-space-lg lg:p-space-xl flex flex-col justify-center">
                        <div class="w-full max-w-md mx-auto flex flex-col">
                            <img src="{{ asset('assets/images/logo.png') }}" class="w-fit h-20 object-contain pb-5 flex-end ">
                          

                            <div class="w-12 h-12 rounded-lg bg-primary-tint flex items-center justify-center mb-space-md">
                                <span class="material-symbols-outlined text-[24px] text-primary">mark_email_read</span>
                            </div>

                            <div class="mb-space-lg">
                                <h2 class="font-headline-md text-xl sm:text-headline-md text-text-primary tracking-tight">
                                    Verify your email
                                </h2>
                                <p class="font-body-md text-[13px] text-text-secondary mt-1 leading-snug">
                                    We sent a 6-digit code to
                                    @if ($masked)
                                        <span class="font-medium text-text-primary">{{ $masked }}</span>.
                                    @else
                                        your email.
                                    @endif
                                    Enter it below to continue.
                                </p>
                            </div>

                            @if (session('status'))
                                <div
                                    class="mb-space-md p-space-sm rounded-sm bg-risk-very-low-tint text-risk-very-low font-caption text-xs">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div
                                    class="mb-space-md p-space-sm rounded-lg bg-error-container text-on-error-container font-caption text-xs">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('verifyOtp') }}" id="otp-form"
                                class="flex flex-col gap-space-md">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}" />
                                <input type="hidden" name="otp" id="otp-value" />

                                <div class="grid grid-cols-6 gap-2 sm:gap-3 mt-7" id="otp-inputs">
                                    @for ($i = 0; $i < 6; $i++)
                                        <input
                                            class="otp-box w-full h-12 sm:h-14 rounded-sm bg-surface-container-lowest border border-border text-center text-lg sm:text-xl font-semibold text-text-primary focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"
                                            type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1"
                                            autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                                            aria-label="Digit {{ $i + 1 }}" />
                                    @endfor
                                </div>

                                <button id="verify-btn" type="submit" disabled
                                    class="w-full  mt-10 h-10 sm:h-11  rounded-full bg-linear-to-r from-primary to-primary-light text-on-primary font-label-md text-[13px] shadow-md hover:from-primary-dark hover:to-primary transition-all flex items-center justify-center gap-space-sm disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:from-primary disabled:hover:to-primary-light">
                                    <span>Verify Code</span>
                                    <span class="material-symbols-outlined text-[18px]">check</span>
                                </button>
                            </form>

                            <form method="POST" action="{{ route('resendOtp') }}" id="resend-form"
                                class="mt-space-lg text-center font-body-md text-xs sm:text-[13px] text-text-secondary">
                                @csrf
                                <input type="hidden" name="email" value="{{ $email }}" />
                                <span id="resend-wait" class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                                    Resend code in <span id="timer"
                                        class="font-semibold text-text-primary tabular-nums">03:00</span>
                                </span>
                                <br />
                                <span id="resend-ready" class="hidden">
                                    Didn’t get the code?
                                    <button type="submit" class="text-primary-light font-medium hover:underline">Resend
                                        code</button>
                                </span>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

     <script src="{{ asset('/js/auth/otp.js') }}" defer></script>
@endsection
