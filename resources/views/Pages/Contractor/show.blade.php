@extends('Layout.app')

@section('content')
    @php
        $fullAddress = collect([
            $details->street,
            $details->barangay,
            $details->city,
            $details->province,
            $details->region,
        ])
            ->filter()
            ->implode(', ');

    @endphp

    <div class="flex flex-col w-full gap-space-lg ">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                [
                    'label' => 'Contractor Management',
                    'url' => url('/contractor'),
                ],
                ['label' => $details->business_name],
            ]" />

            <x-page-title title="Contractor Details" back="true"
                subtitle="View the contractor's business profile, classification, contact details, and location." />
        </div>

        <div
            class="relative flex flex-col gap-space-xl overflow-hidden rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">


            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Business Information" subtitle="The contractor's registered business details."
                    icon="fa-solid fa-building" />
                <div class="flex flex-col gap-space-md sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-space-md min-w-0">
                        <div
                            class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-border bg-surface-container">
                            <img src="{{ $details->logo ? asset($details->logo) : asset('/assets/images/avatar.jpg') }}"
                                alt="{{ $details->business_name }} logo" class="h-full w-full object-cover">
                        </div>

                        <div class="flex min-w-0 flex-col gap-1">
                            <h2 class="truncate font-semibold text-text-primary text-xl">
                                {{ $details->business_name }}
                            </h2>

                            @if ($details->contractor_classification)
                                <span
                                    class="inline-flex w-fit items-center gap-2 rounded-full bg-primary-tint px-3 py-1 text-xs font-semibold text-primary-container">
                                    <i class="fa-solid fa-helmet-safety" aria-hidden="true"></i>
                                    {{ $details->contractor_classification }}
                                </span>
                            @endif

                            @if ($fullAddress)
                                <p class="flex items-start gap-2 text-sm ">
                                    <i class="fa-solid fa-location-dot mt-1 w-4 text-center shrink-0"
                                        aria-hidden="true"></i>
                                    <span class="truncate">{{ $fullAddress }}</span>
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-space-sm sm:flex-row">
                        <a href="{{ url('/contractor') }}"
                            class="inline-flex h-11 items-center justify-center gap-2 rounded-full border border-border px-5 text-sm font-semibold text-text-secondary transition-colors hover:bg-surface-container">
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            Back
                        </a>

                    </div>
                </div>

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="business_name" label="Business Name" readonly placeholder="—"
                        wrapper-class="sm:col-span-2" value="{{ $details->business_name }}" />

                    <x-form.textarea name="description" label="Business Description" readonly placeholder="—"
                        wrapper-class="sm:col-span-2" value="{{ $details->description }}" />

                    <x-form.input name="website" type="text" label="Website" readonly placeholder="—"
                        value="{{ $details->website }}" />

                    <x-form.input name="email" type="text" label="Business Email" readonly placeholder="—"
                        value="{{ $details->email }}" />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Classification & Services"
                    subtitle="The contractor's classification and construction services."
                    icon="fa-solid fa-helmet-safety" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="contractor_classification" label="Contractor Classification" readonly
                        value="{{ $details->contractor_classification }}" />

                    <x-form.input name="services_offered" label="Services Offered" readonly
                        value="{{ $details->services_offered }}" />
                </div>
            </section>

            <hr class="border-border/60">

            {{-- PCAB LICENSE (all optional) --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="PCAB License"
                    subtitle="Philippine Contractors Accreditation Board license details, if available."
                    icon="fa-solid fa-id-card" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="pcab_license_number" label="PCAB License Number" placeholder="Enter license number"
                        wrapper-class="sm:col-span-2" value="{{ $details->pcab_license_number }}" readonly />

                    <x-form.input name="license_issued_at" type="date" label="License Issued Date"
                        value="{{ $details->license_issued_at }}" readonly />

                    <x-form.input name="license_expires_at" type="date" label="License Expiry Date"
                        value="{{ $details->license_expires_at }}" readonly />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Contact Information" subtitle="Primary contact person and communication details."
                    icon="fa-solid fa-address-book" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="contact_person" label="Contact Person" readonly placeholder="—"
                        value="{{ $details->contact_person }}" />

                    <x-form.input name="position" label="Position" readonly placeholder="—"
                        value="{{ $details->position }}" />

                    <x-form.input name="contact_number" type="text" label="Contact Number" readonly placeholder="—"
                        value="{{ $details->contact_number }}" />

                    <x-form.input name="facebook" type="text" label="Facebook Page" readonly placeholder="—"
                        value="{{ $details->facebook }}" />

                    <x-form.input name="instagram" type="text" label="Instagram Profile" readonly placeholder="—"
                        value="{{ $details->instagram }}" />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Business Address" subtitle="The contractor's registered or business location."
                    icon="fa-solid fa-location-dot" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="region" label="Region" readonly placeholder="—" wrapper-class="sm:col-span-2"
                        value="{{ $details->region }}" />

                    <x-form.input name="province" label="Province" readonly placeholder="—"
                        value="{{ $details->province }}" />

                    <x-form.input name="city" label="City / Municipality" readonly placeholder="—"
                        value="{{ $details->city }}" />

                    <x-form.input name="barangay" label="Barangay" readonly placeholder="—"
                        value="{{ $details->barangay }}" />

                    <x-form.input name="street" label="Street / Building / Unit" readonly placeholder="—"
                        value="{{ $details->street }}" />
                </div>
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Additional Notes" subtitle="Other relevant information about this contractor."
                    icon="fa-solid fa-note-sticky" />

                <x-form.textarea name="remarks" label="Remarks" readonly placeholder="—"
                    value="{{ $details->remarks }}" />
            </section>

            @if (Auth::user()->user_type === 'admin')
                <div
                    class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">

                    <a href="{{ route('contractor.edit', $details->id) }}"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full bg-primary px-5 text-sm font-semibold text-white transition-opacity hover:opacity-90">
                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                        Edit Contractor
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
