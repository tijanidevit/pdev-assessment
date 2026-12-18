<?php

namespace App\Http\Controllers;

use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class RoleController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $roles = Role::query()->orderBy('title')->get(); // no pagination, since it is a simple task

        return $this->successResponse(
            RoleResource::collection($roles),
            'Roles retrieved successfully',
        );
    }
}
