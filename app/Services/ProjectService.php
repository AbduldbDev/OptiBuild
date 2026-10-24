<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectHistory;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class ProjectService
{
    public const TRACKED = [
        'name'                   => 'Project name',
        'project_type'           => 'Project type',
        'location'               => 'Location',
        'contractor'             => 'Contractor',
        'project_manager'        => 'Project manager',
        'start_date'             => 'Start date',
        'target_completion_date' => 'Target completion',
        'total_budget'           => 'Total budget',
        'status'                 => 'Status',
        'description'            => 'Description',
    ];

    public function index(string $status)
    {
        $query = Project::query()
            ->where('user_id', Auth::id())
            ->withCount('assessments')
            ->with('latestAssessment')
            ->latest('updated_at');

        switch ($status) {
            case 'active':
                $query->whereNull('archived_at');
                break;

            case 'archived':
                $query->whereNotNull('archived_at');
                break;

            case 'deleted':
                $query->onlyTrashed();
                break;

            default:
                abort(404);
        }

        $items = $query->paginate(10)->withQueryString();

        return compact('items', 'status');
    }


    public function create(array $data): Project
    {
        $project =  Project::create($data + [
            'user_id' => Auth::id()
        ]);

        if ($project) {
            $this->log($project, 'created', 'Project created.', null, Auth::id());
        }

        return $project;
    }

    public function update(Project $project, array $data, ?int $userId = null): Project
    {
        return DB::transaction(function () use ($project, $data, $userId) {
            $before = [];
            foreach (array_keys(self::TRACKED) as $field) {
                $before[$field] = $this->display($field, $project->{$field});
            }

            $project->fill($data)->save();

            $changes = [];
            foreach (self::TRACKED as $field => $label) {
                $after = $this->display($field, $project->{$field});
                if ($before[$field] !== $after) {
                    $changes[$field] = ['label' => $label, 'old' => $before[$field], 'new' => $after];
                }
            }

            if ($changes) {
                $this->log(
                    $project,
                    'updated',
                    'Updated ' . implode(', ', array_map(fn($c) => strtolower($c['label']), $changes)) . '.',
                    $changes,
                    $userId,
                );
            }

            return $project;
        });
    }

    public function archive(Project $project, ?string $reason = null, ?int $userId = null): Project
    {
        return DB::transaction(function () use ($project, $reason, $userId) {
            $project->update([
                'archived_at'    => now(),
                'archived_by'    => $userId,
                'archive_reason' => $reason,
            ]);

            $this->log($project, 'archived', 'Project archived.' . ($reason ? " Reason: {$reason}" : ''), null, $userId);

            return $project;
        });
    }

    public function unarchive(Project $project, ?int $userId = null): Project
    {
        return DB::transaction(function () use ($project, $userId) {
            $project->update(['archived_at' => null, 'archived_by' => null, 'archive_reason' => null]);
            $this->log($project, 'unarchived', 'Project restored from the archive.', null, $userId);

            return $project;
        });
    }

    public function trash(Project $project, ?int $userId = null): void
    {
        DB::transaction(function () use ($project, $userId) {
            $project->forceFill(['deleted_by' => $userId])->save();
            $project->delete();
            $this->log($project, 'deleted', 'Project deleted (can be restored).', null, $userId);
        });
    }

    public function restore(Project $project, ?int $userId = null): Project
    {
        return DB::transaction(function () use ($project, $userId) {
            $project->restore();
            $project->forceFill(['deleted_by' => null])->save();
            $this->log($project, 'restored', 'Project restored from deleted.', null, $userId);

            return $project;
        });
    }

    public function logAssessment(Project $project, string $level, float $score, ?int $userId = null): void
    {
        $this->log($project, 'assessed', sprintf('Risk assessment recorded: %s (%.1f%%).', $level, $score), null, $userId);
    }

    public function log(Project $project, string $event, string $description, ?array $changes = null, ?int $userId = null): ProjectHistory
    {
        return ProjectHistory::create([
            'project_id'  => $project->id,
            'user_id'     => $userId,
            'event'       => $event,
            'description' => $description,
            'changes'     => $changes,
            'ip_address'  => request()?->ip(),
        ]);
    }

    protected function display(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof CarbonInterface) {
            return $value->toDateString();
        }

        return match ($field) {
            'total_budget' => '₱' . number_format((float) $value, 2),
            'project_type' => config("risk.options.project_type.$value", (string) $value),
            'status'       => Project::STATUSES[$value] ?? (string) $value,
            default        => (string) $value,
        };
    }
}
