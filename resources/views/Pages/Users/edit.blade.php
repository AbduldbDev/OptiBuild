@extends('Layout.app')

@section('content')
    @php
        $userTypes = [
            'admin' => 'Administrator',
            'user' => 'User',
        ];

        $functionalRoles = [
            'stakeholder' => 'Project Stakeholder',
            'evaluator' => 'Technical Evaluator / Auditor',
            'municipal' => 'Municipal Engineering Office (LGU)',
        ];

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

    <div class="flex flex-col w-full gap-space-lg max-w-3xl">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[['label' => 'User Management', 'url' => url('/users')], ['label' => 'Update User Account']]" />

            <x-page-title url="/users" title="Update Account" back="true"
                subtitle="Modify the user's information and update their access level and role." />
        </div>

        <form method="POST" action="{{ route('users.update', $details->id) }}" enctype="multipart/form-data"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b.disabled) return false; b.disabled = true;"
            class="relative overflow-hidden bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] p-space-lg md:p-space-xl flex flex-col gap-space-lg">
            @csrf
            @method('PUT')

            @if ($errors->any() && !$errors->hasAny(['name', 'email', 'user_type', 'avatar', 'functional_role', 'designation']))
                <div class="relative p-space-sm rounded-sm bg-error-container text-on-error-container font-caption text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="relative flex flex-col sm:flex-row sm:items-center gap-space-md">
                <div
                    class="shrink-0 w-20 h-20 rounded-full overflow-hidden bg-surface-container flex items-center justify-center border border-border">

                    @if ($details->avatar)
                        <img src="{{ asset($details->avatar) }}" alt="Avatar preview" class="w-full h-full object-cover">
                    @else
                        <img src="{{ asset('/assets/images/avatar.jpg') }}" alt="Avatar preview"
                            class="w-full h-full object-cover">
                    @endif
                </div>

                <x-form.input name="avatar" type="file" label="Profile Photo" hint="JPG, PNG or WebP. Max 2 MB."
                    accept="image/png,image/jpeg,image/webp" wrapper-class="flex-1"
                    class="py-1.5 file:mr-3 file:border-0 file:bg-transparent file:text-xs file:font-semibold file:text-primary-light" />
            </section>

            <hr class="relative border-border/60">


            <section class="relative grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <x-form.input name="name" label="Full Name" required autocomplete="name"
                    placeholder="e.g. Juan Dela Cruz" wrapper-class="sm:col-span-2"
                    value="{{ old('name', $details->name) }}" />

                <x-form.input name="email" type="email" label="Email" autocomplete="email" readonly
                    placeholder="e.g. engr.johndoe@laguna.gov.ph" wrapper-class="sm:col-span-2"
                    value="{{ old('email', $details->email) }}" />

                <x-form.select name="user_type" label="User Type" required placeholder="Select a user type"
                    :options="$userTypes" hint="Controls what this account can access." wrapper-class="sm:col-span-2"
                    value="{{ old('user_type', $details->user_type) }}" />

                <x-form.select name="functional_role" label="Functional Role" required
                    placeholder="Select a functional role" :options="$functionalRoles"
                    value="{{ old('functional_role', $details->functional_role) }}" />

                <x-form.select name="designation" label="Designation" required placeholder="Select a designation"
                    :options="$designations" value="{{ old('designation', $details->designation) }}" />
            </section>


            <div class="relative flex flex-col-reverse sm:flex-row sm:justify-end gap-space-sm pt-space-sm">
                <x-ui.button-cancel text="Cancel" />
                <x-ui.button-blue icon="fa-solid fa-user" text="Update Account" loading-text="Updating Account..." />
            </div>
        </form>
    </div>
@endsection
