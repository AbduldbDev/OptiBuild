@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Projects', 'url' => route('projects.active')],
                ['label' => $project->name, 'url' => route('projects.show', $project->id)],
                ['label' => 'Edit'],
            ]" />
            <x-page-title title="Edit Project" back="true"
                subtitle="Changes are recorded in the project history. Existing assessments keep the details they were run with." />
        </div>

        <form method="POST" action="{{ route('projects.update', $project->id) }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            class="flex flex-col gap-space-xl rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
            @csrf
            @method('PUT')

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Project Information" subtitle="Update the project details."
                    icon="fa-solid fa-diagram-project" />
                @include('Pages.Project._form')
            </section>

            <div
                class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">
                <x-ui.button-cancel text="Cancel" />
                <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Save Changes" loading-text="Saving..." />
            </div>
        </form>
    </div>
@endsection
