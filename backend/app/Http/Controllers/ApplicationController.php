<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Models\Role;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class ApplicationController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request, Role $role): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'nullable', new Enum(ApplicationStatus::class)],
        ]);

        $applications = $role->applications()
            ->when(
                filled($validated['status'] ?? null),
                fn ($query) => $query->where('status', $validated['status'])
            )
            ->orderBy('applicant_name')
            ->get();

        return $this->successResponse([
            'role' => $role,
            'applications' => $applications,
        ], 'Applications retrieved successfully');
    }
}
