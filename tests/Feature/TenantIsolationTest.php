<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_only_see_their_own_companys_projects(): void
    {
        // 1. Setup: Create two companies
        $companyA = Company::create(['name' => 'Company A']);
        $companyB = Company::create(['name' => 'Company B']);

        // Create a user belonging to Company A
        $userA = User::create([
            'company_id' => $companyA->id,
            'name' => 'User A',
            'email' => 'userA@companyA.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Seeding: Directly insert projects for both companies
        Project::create(['name' => 'Project A1', 'company_id' => $companyA->id]);
        Project::create(['name' => 'Project A2', 'company_id' => $companyA->id]);
        Project::create(['name' => 'Project B1', 'company_id' => $companyB->id]);

        // 3. Execution: Perform a GET /projects request as the Company A user.
        $this->actingAs($userA);
        $response = $this->get('/projects');

        // 4. Assertion: Verify that the response contains Company A's projects and strictly excludes Company B's projects.
        $response->assertStatus(200);
        $response->assertSee('Project A1');
        $response->assertSee('Project A2');
        $response->assertDontSee('Project B1');
    }

    public function test_tenant_context_is_set_by_middleware(): void
    {
        $company = Company::create(['name' => 'Test Company']);
        $user = User::create([
            'company_id' => $company->id,
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user);

        // Hit a route to trigger middleware
        $this->get('/projects');

        $this->assertEquals($company->id, app(TenantContext::class)->getTenantId());
    }

    public function test_user_can_only_see_their_own_companys_tasks(): void
    {
        $companyA = Company::create(['name' => 'Company A']);
        $companyB = Company::create(['name' => 'Company B']);

        $userA = User::create([
            'company_id' => $companyA->id,
            'name' => 'User A',
            'email' => 'userA@companyA.com',
            'password' => bcrypt('password'),
        ]);

        $projectA = Project::create(['name' => 'Project A', 'company_id' => $companyA->id]);
        $projectB = Project::create(['name' => 'Project B', 'company_id' => $companyB->id]);

        \App\Models\Task::create(['name' => 'Task A', 'project_id' => $projectA->id, 'company_id' => $companyA->id]);
        \App\Models\Task::create(['name' => 'Task B', 'project_id' => $projectB->id, 'company_id' => $companyB->id]);

        $this->actingAs($userA);

        // Manually set the tenant context as the middleware would
        app(TenantContext::class)->setTenantId($userA->company_id);

        // Directly query Task model - it should be scoped automatically
        $tasks = \App\Models\Task::all();

        $this->assertCount(1, $tasks);
        $this->assertEquals('Task A', $tasks->first()->name);

        // EXTRA: Verify fail-safe (reset context)
        app(TenantContext::class)->setTenantId(0); // or null if we handle it
        $this->assertCount(0, \App\Models\Task::all());
    }

    public function test_user_cannot_view_other_companys_project_details(): void
    {
        $companyA = Company::create(['name' => 'Company A']);
        $companyB = Company::create(['name' => 'Company B']);

        $userA = User::create([
            'company_id' => $companyA->id,
            'name' => 'User A',
            'email' => 'userA@companyA.com',
            'password' => bcrypt('password'),
        ]);

        $projectB = Project::create(['name' => 'Project B', 'company_id' => $companyB->id]);

        $this->actingAs($userA);

        // Attempting to see Project B should result in 404 because of TenantScope
        $response = $this->get('/projects/' . $projectB->id);

        $response->assertStatus(404);
    }

    public function test_user_can_create_task_and_it_is_scoped(): void
    {
        $companyA = Company::create(['name' => 'Company A']);

        $userA = User::create([
            'company_id' => $companyA->id,
            'name' => 'User A',
            'email' => 'userA@companyA.com',
            'password' => bcrypt('password'),
        ]);

        $projectA = Project::create(['name' => 'Project A', 'company_id' => $companyA->id]);

        $this->actingAs($userA);

        $response = $this->post("/projects/{$projectA->id}/tasks", [
            'name' => 'New Isolated Task'
        ]);

        $response->assertStatus(302); // Redirect back

        $task = \App\Models\Task::where('name', 'New Isolated Task')->first();

        $this->assertNotNull($task);
        $this->assertEquals($companyA->id, $task->company_id);
    }
    public function test_user_can_create_project_and_it_is_scoped(): void
    {
        $company = Company::factory()->create();
        $user = User::factory()->create(['company_id' => $company->id]);
        $this->actingAs($user);
        $response = $this->post('/projects', ['name' => 'New Scoped Project']);
        $response->assertRedirect('/projects');
        $this->assertDatabaseHas('projects', ['name' => 'New Scoped Project', 'company_id' => $company->id, 'status' => 'active']);
    }

    public function test_user_can_update_project_status(): void
    {
        $company = Company::factory()->create();
        $user = User::factory()->create(['company_id' => $company->id]);
        $project = Project::factory()->create(['company_id' => $company->id, 'status' => 'active']);
        $this->actingAs($user);
        $response = $this->patch("/projects/{$project->id}/status", ['status' => 'completed']);
        $response->assertRedirect();
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'status' => 'completed']);
    }
}
