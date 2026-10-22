@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg ">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                [
                    'label' => 'Contractor Management',
                    'url' => url('/contractor'),
                ],
                ['label' => 'Add Contractor'],
            ]" />

            <x-page-title title="Add Contractor" back="true"
                subtitle="Register a construction contractor and manage their business profile, classification, contact details, and location." />
        </div>

        <form method="POST" action="{{ route('contractor.store') }}" enctype="multipart/form-data"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            class="relative flex flex-col gap-space-xl overflow-hidden rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
            @csrf

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Business Information"
                    subtitle="Enter the contractor's registered business details." icon="fa-solid fa-building" />

                <div class="flex flex-col gap-space-md rounded-xl  sm:flex-row sm:items-center">
                    <div
                        class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-border bg-surface-container">
                        <img id="image-preview" src="{{ asset('/assets/images/avatar.jpg') }}" alt="Business logo preview"
                            class="h-full w-full object-cover">
                    </div>

                    <div class="flex-1">
                        <x-form.input name="logo" id="image-input" type="file" label="Business Logo"
                            hint="Upload a JPG, PNG, or WebP image. Maximum size: 2 MB."
                            accept="image/png,image/jpeg,image/webp" wrapper-class="w-full"
                            class="py-1.5 file:mr-3 file:rounded-lg file:border-0  file:px-2 file:py-1 file:text-xs file:font-semibold file:text-primary" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="business_name" label="Business Name" required autocomplete="organization"
                        maxlength="255" placeholder="Enter registered business name" wrapper-class="sm:col-span-2" />

                    <x-form.textarea name="description" label="Business Description" required
                        placeholder="Brief description of the business" wrapper-class="sm:col-span-2" />

                    <x-form.input name="website" type="url" label="Website" maxlength="255"
                        placeholder="https://example.com" />

                    <x-form.input name="email" type="email" label="Business Email" autocomplete="email" maxlength="255"
                        placeholder="company@example.com" />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Classification & Services"
                    subtitle="Specify the contractor's classification and construction services."
                    icon="fa-solid fa-helmet-safety" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.select name="contractor_classification" label="Contractor Classification" required
                        placeholder="Select a functional role" :options="config('Options.contractor.classifications')" />

                    <x-form.input name="services_offered" label="Services Offered" required
                        placeholder="e.g. Road, Building, Drainage" />
                </div>
            </section>

            <hr class="border-border/60">

            {{-- PCAB LICENSE (all optional) --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="PCAB License"
                    subtitle="Philippine Contractors Accreditation Board license details, if available."
                    icon="fa-solid fa-id-card" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="pcab_license_number" label="PCAB License Number" maxlength="255"
                        placeholder="Enter license number" wrapper-class="sm:col-span-2" />

                    <x-form.input name="license_issued_at" type="date" label="License Issued Date" />

                    <x-form.input name="license_expires_at" type="date" label="License Expiry Date"
                        hint="Must be on or after the issued date." />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Contact Information"
                    subtitle="Provide the primary contact person and communication details."
                    icon="fa-solid fa-address-book" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="contact_person" label="Contact Person" autocomplete="name" maxlength="255"
                        placeholder="Full name of representative" />

                    <x-form.input name="position" label="Position" maxlength="255"
                        placeholder="e.g. Owner, Project Manager" />

                    {{-- rules: 10-12 characters, so no spaces or dashes --}}
                    <x-form.input name="contact_number" type="tel" label="Contact Number" autocomplete="tel"
                        minlength="10" maxlength="12" hint="10 to 12 digits, no spaces or dashes."
                        placeholder="e.g. 09123456789" />

                    <x-form.input name="facebook" type="url" label="Facebook Page" maxlength="255"
                        placeholder="https://facebook.com/yourpage" />

                    <x-form.input name="instagram" type="url" label="Instagram Profile" maxlength="255"
                        placeholder="https://instagram.com/yourprofile" />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Business Address"
                    subtitle="Specify the contractor's registered or business location in Laguna."
                    icon="fa-solid fa-location-dot" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="region" label="Region" :value="'Region IV-A (CALABARZON)'" wrapper-class="sm:col-span-2" />

                    <x-form.input name="province" label="Province" :value="'Laguna'" />

                    {{-- city is nullable in the rules, so it is no longer marked required here --}}
                    <x-form.input name="city" label="City / Municipality" maxlength="255"
                        placeholder="Enter city or municipality" />

                    <x-form.input name="barangay" label="Barangay" maxlength="255" placeholder="Enter barangay" />

                    <x-form.input name="street" label="Street / Building / Unit" maxlength="255"
                        placeholder="Enter street address" />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Additional Notes" subtitle="Add any relevant information about this contractor."
                    icon="fa-solid fa-note-sticky" />

                <x-form.textarea name="remarks" label="Remarks" placeholder="Enter additional notes (optional)" />
            </section>

            <div
                class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">
                <x-ui.button-cancel text="Cancel" />

                <x-ui.button-blue icon="fa-solid fa-building" text="Create Contractor"
                    loading-text="Creating Contractor..." />
            </div>
        </form>
    </div>

    <script src="{{ asset('/js/form/image-preview.js') }}"></script>
@endsection
