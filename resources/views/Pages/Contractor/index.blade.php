@extends('Layout.app')
@php
    $columns = [
        ['label' => 'Business Name'],
        ['label' => 'Classification'],
        ['label' => 'Services offered'],
        ['label' => 'Address'],
        ['label' => 'Contacts', 'sortable' => false],
        ['label' => 'Remarks'],
        ['label' => 'Socials', 'sortable' => false],
        ['label' => 'Action', 'class' => 'px-6', 'align' => 'right', 'sortable' => false, 'searchable' => false],
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-page-title url="/contractor" title="Contractor Management" back="false"
                subtitle="Manage contractor records, business information and contact details"
                button-text="Add New Contractor" button-route="contractor.create" :access="['admin']" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search contractor..."
            empty="No contractor match your search.">
            @foreach ($items as $item)
                @php
                    $created = $item->created_at ? \Carbon\Carbon::parse($item->created_at) : null;
                @endphp
                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-3">
                            @if ($item->logo)
                                <img src="{{ asset($item->logo) }}" alt="{{ $item->business_name }} logo"
                                    class="h-8 w-8 shrink-0 rounded-full object-cover border border-gray-200">
                            @else
                                <div
                                    class="h-8 w-8 shrink-0 rounded-full   bg-primary-light text-on-primary flex items-center justify-center text-sm font-semibold">
                                    {{ Str::upper(Str::substr($item->business_name, 0, 1)) }}
                                </div>
                            @endif

                            <span class="font-semibold text-gray-900">{{ $item->business_name }}</span>
                        </div>
                    </td>
                    <td class="py-4 px-4">{{ $item->contractor_classification }}</td>
                    <td class="py-4 px-4">{{ $item->services_offered }}</td>
                    <td class="px-4 py-4">
                        <div class="max-w-50 truncate" title="{{ $item->street }}">
                            {{ collect([$item->street, $item->barangay, $item->city, $item->province, $item->region])->filter()->implode(', ') ?:'N/A' }}
                        </div>
                    </td>

                    <td class="py-4 px-4 align-top">
                        <div class="flex flex-col">
                            @if ($item->contact_person)
                                <div class="font-semibold text-gray-900">
                                    {{ $item->contact_person }}
                                </div>
                            @endif

                            @if ($item->position)
                                <div class="text-xs text-gray-500">
                                    {{ $item->position }}
                                </div>
                            @endif

                            @if ($item->contact_number)
                                <a href="tel:{{ $item->contact_number }}"
                                    class="mt-2 inline-flex items-center gap-2 text-xs text-gray-700 hover:text-primary transition-colors">
                                    <i class="fa-solid fa-phone w-3 text-center text-gray-400"></i>
                                    {{ $item->contact_number }}
                                </a>
                            @endif

                            @if (!$item->contact_person && !$item->position && !$item->contact_number)
                                <span class="text-gray-400">—</span>
                            @endif
                        </div>
                    </td>


                    <td class="px-4 py-4">
                        <div class="max-w-50 truncate" title="{{ $item->remarks }}">
                            {{ $item->remarks ?: 'N/A' }}
                        </div>
                    </td>

                    <td class="py-4 px-4 align-center">
                        <div class="flex flex-wrap items-center gap-2.5">
                            @if ($item->email)
                                <a href="mailto:{{ $item->email }}" title="{{ $item->email }}"
                                    aria-label="Email {{ $item->email }}"
                                    class="h-8 w-8 inline-flex items-center justify-center rounded-full bg-white text-red-600 shadow-md ring-1 ring-black/5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                    <i class="fa-solid fa-envelope"></i>
                                </a>
                            @endif

                            @if ($item->website)
                                <a href="{{ Str::startsWith($item->website, ['http://', 'https://']) ? $item->website : 'https://' . $item->website }}"
                                    target="_blank" rel="noopener noreferrer" title="{{ $item->website }}"
                                    aria-label="Website"
                                    class="h-8 w-8 inline-flex items-center justify-center rounded-full bg-white text-emerald-600 shadow-md ring-1 ring-black/5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                    <i class="fa-solid fa-globe"></i>
                                </a>
                            @endif

                            @if ($item->facebook)
                                <a href="{{ Str::startsWith($item->facebook, ['http://', 'https://']) ? $item->facebook : 'https://' . $item->facebook }}"
                                    target="_blank" rel="noopener noreferrer" title="{{ $item->facebook }}"
                                    aria-label="Facebook"
                                    class="h-8 w-8 inline-flex items-center justify-center rounded-full bg-white text-[#1877F2] shadow-md ring-1 ring-black/5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            @endif

                            @if ($item->instagram)
                                <a href="{{ Str::startsWith($item->instagram, ['http://', 'https://']) ? $item->instagram : 'https://' . $item->instagram }}"
                                    target="_blank" rel="noopener noreferrer" title="{{ $item->instagram }}"
                                    aria-label="Instagram"
                                    class="h-8 w-8 inline-flex items-center justify-center rounded-full bg-white text-[#E4405F] shadow-md ring-1 ring-black/5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            @endif

                            @if (!$item->email && !$item->website && !$item->facebook && !$item->instagram)
                                <span class="text-gray-400 text-sm">N/A</span>
                            @endif
                        </div>
                    </td>

                    <td class="py-4 px-6 text-right">
                        <div class="inline-flex items-center gap-1.5">

                            <a href="{{ url('/contractor/' . $item->id . '/details') }}" title="View"
                                aria-label="View {{ $item->name }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-primary-tint text-primary-light shadow-sm transition-colors">
                                <i class="fa-solid fa-eye text-[13px]"></i>
                            </a>

                            @if (Auth::user()->user_type === 'admin')
                                <a href="{{ url('/contractor/' . $item->id . '/edit') }}" title="Edit"
                                    aria-label="Edit {{ $item->name }}"
                                    class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-risk-moderate-tint text-risk-moderate shadow-sm transition-colors">
                                    <i class="fa-solid fa-pen-to-square text-[13px]"></i>
                                </a>

                                <x-alert.delete-confirmation :action="url('/contractor/delete/' . $item->id)" :name="$item->business_name"
                                    title="Delete contractor?" />
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-sortable-table>
    </div>
@endsection
