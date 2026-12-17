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

        $response = $this->getJson(route('roles.applications.index', ['roleId' => $role->id]));

        $response->assertOk()
            ->assertJsonPath('data.id', $role->id)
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
            'roleId' => $role->id,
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
            'roleId' => $role->id,
            'status' => 'Pending',
        ]));

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'The given data was invalid.')
            ->assertJsonStructure(['errors' => ['status']]);
    }

    public function test_missing_role_uses_the_standard_error_response(): void
    {
        $response = $this->getJson(route('roles.applications.index', ['roleId' => 999]));

        $response->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Role not found.');
    }

    public function test_all_roles_can_be_fetched(): void
    {
        Role::create(['title' => 'Frontend Engineer']);
        Role::create(['title' => 'Backend Engineer']);

        $response = $this->getJson(route('roles.index'));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.title', 'Backend Engineer');
    }

    public function test_a_new_application_status_can_be_updated(): void
    {
        $role = Role::create(['title' => 'Frontend Engineer']);
        $application = Application::create([
            'role_id' => $role->id,
            'applicant_name' => 'Chinedu Okafor',
        ]);

        $response = $this->patchJson(route('applications.status.update', ['applicationId' => $application->id]), [
            'status' => ApplicationStatus::Shortlisted->value,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', ApplicationStatus::Shortlisted->value);
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Shortlisted->value,
        ]);
    }

    public function test_invalid_application_decision_leaves_the_existing_status_unchanged(): void
    {
        $role = Role::create(['title' => 'Frontend Engineer']);
        $application = Application::create([
            'role_id' => $role->id,
            'applicant_name' => 'Amina Yusuf',
        ]);

        $response = $this->patchJson(route('applications.status.update', ['applicationId' => $application->id]), [
            'status' => 'Pending',
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false);
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::New->value,
        ]);
    }

    public function test_missing_application_uses_the_standard_error_response(): void
    {
        $response = $this->patchJson(route('applications.status.update', ['applicationId' => 999]), [
            'status' => ApplicationStatus::Shortlisted->value,
        ]);

        $response->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Application not found.');
    }
}
