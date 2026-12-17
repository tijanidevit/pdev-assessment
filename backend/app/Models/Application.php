<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['role_id', 'applicant_name', 'status'];

    protected $attributes = [
        'status' => ApplicationStatus::New->value,
    ];

    protected function casts(): array
    {
        return ['status' => ApplicationStatus::class];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
