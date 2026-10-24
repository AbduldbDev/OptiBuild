<?php

namespace App\Http\Controllers;

use App\Http\Requests\RiskAssesment\Store;
use App\Models\Project;
use App\Models\RiskAssessment;
use App\Models\RiskLevel;
use App\Services\AiRecommendationService;
use App\Services\ProjectService;
use App\Services\RiskAssessmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class RiskAssessmentController extends Controller
{
    public function __construct(
        protected RiskAssessmentService $service,
        protected AiRecommendationService $ai,
        protected ProjectService $projects,
    ) {}


    public function index()
    {
        $items = RiskAssessment::with('project')
            ->latest()
            ->paginate(10);

        $riskColors = RiskLevel::colorMap();

        return view('Pages.RiskAssesment.index', compact('items', 'riskColors'));
    }

    public function create($id)
    {
        try {
            $project = Project::findOrFail($id);

            if ($project->isArchived()) {
                return redirect()
                    ->route('projects.show', $project->id)
                    ->with('error', 'This project is archived. Unarchive it to add a new assessment.');
            }

            return view('Pages.RiskAssesment.create', [
                'project'  => $project,
                'previous' => $project->latestAssessment,
            ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('projects.active')
                ->with('error', 'Unable to open the risk assessment form.');
        }
    }

    public function store(Store $request, $id)
    {
        try {
            $project = Project::findOrFail($id);
            $userId = $request->user()?->id;

            if ($project->isArchived()) {
                return redirect()
                    ->route('projects.show', $project->id)
                    ->with('error', 'This project is archived. Unarchive it to add a new assessment.');
            }

            $assessment = $this->service->assessAndStore(
                $this->payload($request, $project),
                $userId
            );

            $this->projects->logAssessment(
                $project,
                $assessment->overall_level,
                (float) $assessment->overall_risk,
                $userId
            );

            $this->ai->generateFor($assessment);

            return redirect()
                ->route('risk-assessment.show', $assessment->id)
                ->with('success', 'Risk assessment completed and saved.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Unable to complete the risk assessment. Please try again.');
        }
    }

    public function show($id)
    {
        try {
            $item = RiskAssessment::withTrashed()
                ->with('project')
                ->findOrFail($id);

            return view('Pages.RiskAssesment.show', [
                'assessment' => $item,
            ]);
        } catch (\Throwable $e) {
            return redirect()
                ->route('risk-assessment.index')
                ->with('error', 'Unable to display the risk assessment.');
        }
    }

    public function closeOut(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'actual_delay_days' => ['required', 'integer', 'min:0'],
                'actual_cost_overrun_percent' => ['required', 'numeric', 'between:-100,1000'],
            ]);

            $this->service->closeOut((int) $id, $data);

            return redirect()
                ->route('risk-assessment.show', $id)
                ->with('success', 'Project outcome recorded.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Unable to record the project outcome. Please try again.');
        }
    }

    public function delete($id)
    {
        try {
            $assessment = $this->service->delete($id);

            $assessment->forceFill([
                'deleted_by' => Auth::id(),
            ])->saveQuietly();

            if ($assessment->project_id) {
                return redirect()
                    ->route('projects.show', $assessment->project_id)
                    ->with('success', 'Assessment deleted. It can be restored from the project page.');
            }

            return redirect()
                ->route('risk-assessment.index')
                ->with('success', 'Assessment deleted.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', 'Unable to delete the risk assessment. Please try again.');
        }
    }

    public function restore($id)
    {
        try {
            $assessment = RiskAssessment::onlyTrashed()
                ->findOrFail($id);

            $assessment->restore();

            $assessment->forceFill([
                'deleted_by' => null,
            ])->saveQuietly();

            return redirect()
                ->route('risk-assessment.show', $assessment->id)
                ->with('success', 'Assessment restored.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', 'Unable to restore the risk assessment. Please try again.');
        }
    }

    protected function payload(Store $request, Project $project): array
    {
        $data = $request->validated();

        $data['factors'] = collect(array_keys(config('risk.factors')))
            ->mapWithKeys(fn($key) => [
                $key => $data["factor_$key"] ?? null,
            ])
            ->all();

        $data['privacy_consent_at'] = now();

        return $data + [
            'project_id'             => $project->id,
            'project_name'           => $project->name,
            'project_type'           => $project->project_type,
            'project_location'       => $project->location,
            'contractor'             => $project->contractor,
            'project_manager'        => $project->project_manager,
            'start_date'             => $project->start_date->toDateString(),
            'target_completion_date' => $project->target_completion_date->toDateString(),
            'total_budget'           => $project->total_budget,
        ];
    }
}
