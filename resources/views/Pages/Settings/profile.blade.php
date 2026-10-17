@extends('Layout.app')

@section('content')
    @php
        $functionalRoles = [
            'Project Stakeholder' => 'Project Stakeholder',
            'Technical Evaluator / Auditor' => 'Technical Evaluator / Auditor',
            'Municipal Engineering Office (LGU)' => 'Municipal Engineering Office (LGU)',
        ];

        $designations = [
            'Civil Engineer' => 'Civil Engineer',
            'Licensed Contractor / PCAB' => 'Licensed Contractor / PCAB',
            'Project Manager' => 'Project Manager',
            'Site / QA Engineer' => 'Site / QA Engineer',
            'Municipal Planning Officer' => 'Municipal Planning Officer',
        ];
    @endphp


    <div class="flex flex-col w-full gap-space-lg">
        <x-page-title url="/users" title="Profile Settings"
            subtitle="Manage your personal information, account details, and password." />

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-space-lg items-start ">
            <div
                class="min-w-0 overflow-hidden bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] p-space-lg md:p-space-xl">
                <form method="POST" action="{{ route('users.update', Auth::user()->id) }}" enctype="multipart/form-data"
                    onsubmit="const button = this.querySelector('#submit-button'); if (button.disabled) return false; button.disabled = true; button.classList.remove('from-primary', 'to-primary-light', 'hover:from-primary-dark', 'hover:to-primary'); button.classList.add('bg-gray-400', 'cursor-not-allowed', 'opacity-60'); button.innerHTML = '<i class=\'fa-solid fa-spinner fa-spin mr-2\'></i> Updating Account...';">
                    @csrf
                    @method('PUT')
                    <x-ui.panel-title title="Account Information" subtitle="Update your account information." />

                    <section class="relative flex flex-col sm:flex-row sm:items-center gap-space-md mt-3">
                        <div
                            class="shrink-0 w-20 h-20 rounded-full overflow-hidden bg-surface-container flex items-center justify-center border border-border">
                            @if (Auth::user()->avatar)
                                <img src="{{ asset(Auth::user()->avatar) }}" alt="Avatar preview"
                                    class="w-full h-full object-cover">
                            @else
                                <img src="{{ asset('/assets/images/avatar.jpg') }}" alt="Avatar preview"
                                    class="w-full h-full object-cover">
                            @endif
                        </div>

                        <x-form.input name="avatar" type="file" label="Profile Photo" hint="JPG, PNG or WebP. Max 2 MB."
                            accept="image/png,image/jpeg,image/webp" wrapper-class="flex-1"
                            class="py-1.5 file:mr-3 file:border-0 file:bg-transparent file:text-xs file:font-semibold file:text-primary-light" />
                    </section>

                    <hr class="relative border-border/60 my-2">


                    <section class="relative grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                        <x-form.input name="name" label="Full Name" required autocomplete="name"
                            placeholder="e.g. Juan Dela Cruz" wrapper-class="sm:col-span-2"
                            value="{{ old('name', Auth::user()->name) }}" />

                        <x-form.input name="email" type="email" label="Email" autocomplete="email" readonly
                            placeholder="e.g. engr.johndoe@laguna.gov.ph" wrapper-class="sm:col-span-2"
                            value="{{ old('email', Auth::user()->email) }}" />

                        <x-form.input name="user_type" type="user_type" label="User Type" autocomplete="email" readonly
                            wrapper-class="sm:col-span-2"
                            value="{{ old('user_type', ucfirst(Auth::user()->user_type)) }}" />

                        <x-form.select name="functional_role" label="Functional Role" required
                            placeholder="Select a functional role" :options="$functionalRoles"
                            value="{{ old('functional_role', Auth::user()->functional_role) }}" />

                        <x-form.select name="designation" label="Designation" required placeholder="Select a designation"
                            :options="$designations" value="{{ old('designation', Auth::user()->designation) }}" />
                    </section>


                    <div class="relative flex flex-col-reverse sm:flex-row sm:justify-end gap-space-sm pt-space-sm mt-3">
                        <x-ui.button-cancel text="Cancel" />
                        <x-ui.button-blue icon="fa-solid fa-save" text="Save Information"
                            loading-text="Saving Information..." />
                    </div>
                </form>
            </div>
            <section
                class="min-w-0 overflow-hidden bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] p-space-lg md:p-space-xl">

                <x-ui.panel-title title="Change Password" subtitle=" Update your password to keep your account secure." />

                <form action="{{ route('settings.update-password') }}" method="POST"
                    class="mt-3 flex flex-col gap-space-md"
                    onsubmit="const b = this.querySelector('button[type=submit]'); if (b.disabled) return false; b.disabled = true;">
                    @csrf
                    @method('PUT')

                    <x-form.input name="current_password" type="password" label="Current Password"
                        autocomplete="current-password" required placeholder="***********" />

                    <x-form.input name="password" type="password" label="New Password" autocomplete="new-password" required
                        placeholder="***********" />

                    <x-form.input name="password_confirmation" type="password" label="Confirm New Password"
                        autocomplete="new-password" required placeholder="***********" />

                    <div class="flex justify-end pt-space-sm">
                        <x-ui.button-blue icon="fa-solid fa-key" text="Change Password"
                            loading-text="Updating password..." />
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
