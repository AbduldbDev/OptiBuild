<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\Store;
use App\Models\Project;
use App\Models\RiskLevel;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    protected ProjectService $service;
    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $data = $this->service->index($request->route('status', 'active'));

        return view('Pages.Project.index', $data);
    }

    public function create()
    {
        return view('Pages.Project.create', ['municipalities' => $this->municipalities()]);
    }

    public function store(Store $request)
    {
        try {
            $project = $this->service->create($request->validated());

            return redirect()->route('projects.show', $project->id)
                ->with('success', 'Project created. You can now run a risk assessment for it.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $project = Project::withTrashed()->with(['creator', 'archivedBy', 'deletedBy'])->findOrFail($id);

        return view('Pages.Project.show', [
            'project'           => $project,
            'assessments'       => $project->assessments()->get(),
            'deletedAssessments' => $project->assessments()->onlyTrashed()->get(),
            'histories'         => $project->histories()->with('user')->paginate(15, ['*'], 'history_page'),
            'riskColors'        => RiskLevel::colorMap(),
        ]);
    }

    public function edit($id)
    {
        try {
            $project = Project::withTrashed()->findOrFail($id);

            if ($blocked = $this->lockedReason($project)) {
                return redirect()
                    ->route('projects.show', $project->id)
                    ->with('error', $blocked);
            }

            return view('Pages.Project.edit', [
                'project'        => $project,
                'municipalities' => $this->municipalities(),
            ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('projects.active')
                ->with('error', 'Unable to open the project for editing.');
        }
    }

    public function update(Store $request, $id)
    {
        try {
            $project = Project::withTrashed()->findOrFail($id);

            if ($blocked = $this->lockedReason($project)) {
                return redirect()
                    ->route('projects.show', $project->id)
                    ->with('error', $blocked);
            }

            $this->service->update(
                $project,
                $request->validated(),
                $request->user()?->id
            );

            return redirect()
                ->route('projects.show', $project->id)
                ->with('success', 'Project updated.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('projects.active')
                ->with('error', 'Unable to update the project. Please try again.');
        }
    }

    public function archive(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'archive_reason' => ['nullable', 'string', 'max:255'],
            ]);

            $project = Project::findOrFail($id);

            if (!$project->isArchived()) {
                $this->service->archive(
                    $project,
                    $data['archive_reason'] ?? null,
                    $request->user()?->id
                );
            }

            return redirect()
                ->route('projects.show', $project->id)
                ->with('success', 'Project archived.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('projects.active')
                ->with('error', 'Unable to archive the project. Please try again.');
        }
    }

    public function unarchive(Request $request, $id)
    {
        try {
            $project = Project::findOrFail($id);

            if ($project->isArchived()) {
                $this->service->unarchive(
                    $project,
                    $request->user()?->id
                );
            }

            return redirect()
                ->route('projects.show', $project->id)
                ->with('success', 'Project unarchived.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('projects.active')
                ->with('error', 'Unable to unarchive the project. Please try again.');
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $project = Project::findOrFail($id);

            $this->service->trash(
                $project,
                $request->user()?->id
            );

            return redirect()
                ->route('projects.active', ['view' => 'trashed'])
                ->with('success', 'Project deleted. You can restore it from the Deleted tab.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('projects.active', ['view' => 'trashed'])
                ->with('error', 'Unable to delete the project. Please try again.');
        }
    }

    public function restore(Request $request, $id)
    {
        try {
            $project = Project::onlyTrashed()->findOrFail($id);

            $this->service->restore(
                $project,
                $request->user()?->id
            );

            return redirect()
                ->route('projects.show', $project->id)
                ->with('success', 'Project restored.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('projects.active', ['view' => 'trashed'])
                ->with('error', 'Unable to restore the project. Please try again.');
        }
    }

    protected function lockedReason(Project $project): ?string
    {
        return match (true) {
            $project->trashed()    => 'Restore this project before editing it.',
            $project->isArchived() => 'Unarchive this project before editing it.',
            default                => null,
        };
    }

    protected function municipalities(): array
    {
        return array_combine(
            config('risk.laguna_municipalities'),
            config('risk.laguna_municipalities')
        );
    }
}
