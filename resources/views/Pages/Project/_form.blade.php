@php $p = $project ?? null; @endphp

<div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
    <x-form.input name="name" label="Project Name" required placeholder="Enter project name"
        wrapper-class="sm:col-span-2" :value="old('name', $p?->name)" />

    <x-form.select name="project_type" label="Project Type" required placeholder="Select project type" :options="config('risk.options.project_type')"
        :value="old('project_type', $p?->project_type)" />

    <x-form.select name="location" label="Project Location" required placeholder="Select city / municipality"
        :options="$municipalities" :value="old('location', $p?->location)" />

    <x-form.input name="start_date" type="date" label="Project Start Date" required
        min="{{ config('risk.scope_years.from') }}-01-01" max="{{ config('risk.scope_years.to') }}-12-31"
        :value="old('start_date', $p?->start_date?->toDateString())" />

    <x-form.input name="target_completion_date" type="date" label="Target Completion Date" required
        :value="old('target_completion_date', $p?->target_completion_date?->toDateString())" />

    <x-form.input name="total_budget" type="number" step="0.01" min="1" label="Total Budget (PHP)" required
        placeholder="e.g. 25000000" :value="old('total_budget', $p?->total_budget)" />

    <x-form.select name="status" label="Status" required placeholder="Select status" :options="\App\Models\Project::STATUSES"
        :value="old('status', $p?->status ?? 'active')" />

    <x-form.input name="contractor" label="Contractor" required placeholder="e.g. Builder group" :value="old('contractor', $p?->contractor)" />

    <x-form.input name="project_manager" label="Project Manager" required placeholder="Full name of project manager"
        :value="old('project_manager', $p?->project_manager)" />

    <div class="sm:col-span-2">
        <x-form.textarea name="description" label="Description" placeholder="Optional notes about the project"
            :value="old('description', $p?->description)" />
    </div>
</div>
