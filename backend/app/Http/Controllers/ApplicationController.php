<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Http\Requests\Application\UpdateApplicationStatusRequest;
use App\Http\Resources\ApplicationResource;
use App\Http\Resources\RoleResource;
use App\Models\Application;
use App\Models\Role;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class ApplicationController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request, int $roleId): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'nullable', new Enum(ApplicationStatus::class)],
        ]);

        $role = Role::query()
            ->with(['applications' => function ($query) use ($validated): void {
                $query->when(
                    filled($validated['status'] ?? null),
                    fn ($query) => $query->where('status', $validated['status'])
                )->orderBy('applicant_name');
            }])
            ->find($roleId);

        if (! $role) {
            return $this->errorResponse('Role not found.', 404);
        }

        return $this->successResponse(new RoleResource($role), 'Applications retrieved successfully');
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, int $applicationId): JsonResponse
    {
        $application = Application::find($applicationId);

        if (! $application) {
            return $this->errorResponse('Application not found.', 404);
        }

        if ($application->status !== ApplicationStatus::NEW) {
            return $this->errorResponse(
                'Only new applications can receive a decision.',
                422,
            );
        }

        $application->update(['status' => $request->validated('status')]);

        return $this->successResponse(
            new ApplicationResource($application->fresh()->load('role')),
            'Application status updated successfully',
        );
    }
}
