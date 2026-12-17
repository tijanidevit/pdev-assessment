<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $frontendRole = Role::create(['title' => 'Frontend Engineer']);
        $backendRole = Role::create(['title' => 'Backend Engineer']);

        Application::insert([
            [
                'role_id' => $frontendRole->id,
                'applicant_name' => 'Ada Lovelace',
                'status' => ApplicationStatus::New->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role_id' => $frontendRole->id,
                'applicant_name' => 'Grace Hopper',
                'status' => ApplicationStatus::Shortlisted->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role_id' => $backendRole->id,
                'applicant_name' => 'Linus Torvalds',
                'status' => ApplicationStatus::New->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role_id' => $backendRole->id,
                'applicant_name' => 'Margaret Hamilton',
                'status' => ApplicationStatus::Declined->value,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
