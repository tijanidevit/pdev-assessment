<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'role_id' => $this->role_id,
            'applicant_name' => $this->applicant_name,
            'status' => $this->status?->value,
            'role' => new RoleResource($this->whenLoaded('role')),
        ];
    }
}
