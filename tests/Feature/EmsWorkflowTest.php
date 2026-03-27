<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmsWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_can_create_employee(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post(route('admin.employees.store'), [
            'name' => 'John Employee',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'designation' => 'Developer',
            'joining_date' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('admin.employees.index'));
        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }

    public function test_employee_can_submit_leave_request(): void
    {
        $employee = User::factory()->create();
        $employee->assignRole('employee');

        $response = $this->actingAs($employee)->post(route('employee.leave-requests.store'), [
            'from_date' => now()->addDay()->toDateString(),
            'to_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Medical appointment',
        ]);

        $response->assertRedirect(route('employee.leave-requests.index'));
        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $employee->id,
            'status' => 'pending',
        ]);
    }

    public function test_employee_can_manage_qualification_and_experience(): void
    {
        $employee = User::factory()->create();
        $employee->assignRole('employee');

        $qualificationResponse = $this->actingAs($employee)->post(route('employee.qualifications.store'), [
            'title' => 'BSc Computer Science',
            'institute' => 'ABC University',
            'passing_year' => 2020,
        ]);
        $qualificationResponse->assertRedirect(route('employee.qualifications.index'));

        $experienceResponse = $this->actingAs($employee)->post(route('employee.experiences.store'), [
            'company' => 'Tech Corp',
            'position' => 'Engineer',
            'start_date' => '2022-01-01',
            'end_date' => '2023-12-31',
        ]);
        $experienceResponse->assertRedirect(route('employee.experiences.index'));

        $this->assertDatabaseHas('qualifications', ['user_id' => $employee->id, 'title' => 'BSc Computer Science']);
        $this->assertDatabaseHas('experiences', ['user_id' => $employee->id, 'company' => 'Tech Corp']);
    }
}
