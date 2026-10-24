@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[['label' => 'Projects', 'url' => route('projects.active')], ['label' => 'New Project']]" />
            <x-page-title title="New Project" back="true"
                subtitle="Register the project first. Risk assessments are added to it afterwards." />
        </div>

        <form method="POST" action="{{ route('projects.store') }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            class="flex flex-col gap-space-xl rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
            @csrf

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Project Information" subtitle="Basic details of the project."
                    icon="fa-solid fa-diagram-project" />
                @include('Pages.Project._form')
            </section>

            <div
                class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">
                <x-ui.button-cancel text="Cancel" />
                <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Create Project" loading-text="Saving..." />
            </div>
        </form>
    </div>
@endsection
