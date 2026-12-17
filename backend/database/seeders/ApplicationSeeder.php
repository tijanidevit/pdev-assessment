<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::query()->whereIn('title', [
            'Frontend Engineer',
            'Backend Engineer',
        ])->get()->keyBy('title');

        $applications = [
            ['role' => 'Frontend Engineer', 'name' => 'Chinedu Okafor', 'status' => ApplicationStatus::New],
            ['role' => 'Frontend Engineer', 'name' => 'Mustapha Tijani', 'status' => ApplicationStatus::Shortlisted],
            ['role' => 'Backend Engineer', 'name' => 'Tunde Adeyemi', 'status' => ApplicationStatus::New],
            ['role' => 'Backend Engineer', 'name' => 'Ngozi Nwosu', 'status' => ApplicationStatus::Declined],
        ];

        foreach ($applications as $application) {
            Application::updateOrCreate(
                [
                    'role_id' => $roles[$application['role']]->id,
                    'applicant_name' => $application['name'],
                ],
                ['status' => $application['status']],
            );
        }
    }
}
