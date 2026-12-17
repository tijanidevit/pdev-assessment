<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_applications_are_limited_to_the_selected_role(): void
    {
        $role = Role::create(['title' => 'Frontend Engineer']);
        $otherRole = Role::create(['title' => 'Backend Engineer']);
        Application::create([
            'role_id' => $role->id,
            'applicant_name' => 'Ada Lovelace',
        ]);
        Application::create([
            'role_id' => $otherRole->id,
            'applicant_name' => 'Linus Torvalds',
        ]);

        $response = $this->getJson(route('roles.applications.index', $role));

        $response->assertOk()
            ->assertJsonPath('data.role.id', $role->id)
            ->assertJsonCount(1, 'data.applications')
            ->assertJsonPath('data.applications.0.applicant_name', 'Ada Lovelace');
    }

    public function test_applications_can_be_filtered_by_status(): void
    {
        $role = Role::create(['title' => 'Frontend Engineer']);
        Application::create([
            'role_id' => $role->id,
            'applicant_name' => 'Ada Lovelace',
        ]);
        Application::create([
            'role_id' => $role->id,
            'applicant_name' => 'Grace Hopper',
            'status' => ApplicationStatus::Shortlisted,
        ]);

        $response = $this->getJson(route('roles.applications.index', [
            'role' => $role,
            'status' => 'Shortlisted',
        ]));

        $response->assertOk()
            ->assertJsonCount(1, 'data.applications')
            ->assertJsonPath('data.applications.0.applicant_name', 'Grace Hopper');
    }

    public function test_invalid_status_filter_uses_the_standard_error_response(): void
    {
        $role = Role::create(['title' => 'Frontend Engineer']);

        $response = $this->getJson(route('roles.applications.index', [
            'role' => $role,
            'status' => 'Pending',
        ]));

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'The given data was invalid.')
            ->assertJsonStructure(['errors' => ['status']]);
    }
}
