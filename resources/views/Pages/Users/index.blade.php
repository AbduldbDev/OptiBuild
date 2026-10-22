@extends('Layout.app')
@php
    $userTypeBadges = [
        'admin' => 'bg-primary-tint text-primary-container',
        'user' => 'bg-surface-container text-text-primary',
    ];

    $columns = [
        ['label' => 'Name', 'class' => 'px-6'],
        ['label' => 'Email'],
        ['label' => 'User Type'],
        ['label' => 'Functional Role'],
        ['label' => 'Designation'],
        ['label' => 'Created At'],
        ['label' => 'Action', 'class' => 'px-6', 'align' => 'right', 'sortable' => false, 'searchable' => false],
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-page-title url="/users" title="User Management" back="false"
                subtitle="Manage existing user accounts and update their access levels and roles." button-text="Add New User"
                button-route="users.create" :access="['admin']" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search users…"
            empty="No users match your search.">
            @foreach ($users as $user)
                @php
                    $created = $user->created_at ? \Carbon\Carbon::parse($user->created_at) : null;
                @endphp
                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="py-4 px-6">{{ $user->name }}</td>
                    <td class="py-4 px-4">{{ $user->email }}</td>
                    <td class="py-4 px-4">
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[13px] font-semibold {{ $userTypeBadges[$user->user_type] ?? 'bg-surface-container text-text-primary' }}">
                            <span>{{ ucfirst($user->user_type) }}</span>
                        </span>
                    </td>
                    <td class="py-4 px-4">{{ $user->functional_role }}</td>
                    <td class="py-4 px-4">{{ $user->designation }}</td>
                    <td class="py-4 px-4" data-sort="{{ $created?->timestamp }}">
                        {{ $created?->format('F d, Y') ?? 'N/A' }}
                    </td>
                    <td class="py-4 px-6 text-right">
                        <div class="inline-flex items-center gap-1.5">

                            {{-- <a href="{{ url('/users/' . $user->id) }}" title="View" aria-label="View {{ $user->name }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-primary-tint text-primary-light shadow-sm transition-colors">
                                <i class="fa-solid fa-eye text-[13px]"></i>
                            </a> --}}


                            <a href="{{ url('/users/' . $user->id . '/edit') }}" title="Edit"
                                aria-label="Edit {{ $user->name }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-risk-moderate-tint text-risk-moderate shadow-sm transition-colors">
                                <i class="fa-solid fa-pen-to-square text-[13px]"></i>
                            </a>


                            @unless ($user->id === auth()->id())
                                <x-alert.delete-confirmation :action="url('/users/delete/' . $user->id)" :name="$user->name" title="Delete user?" />
                            @endunless
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-sortable-table>
    </div>
@endsection
