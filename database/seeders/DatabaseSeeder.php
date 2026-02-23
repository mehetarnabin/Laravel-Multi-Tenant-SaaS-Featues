<?php

namespace Database\Seeders;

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
        // Create Company A
        $companyA = \App\Models\Company::create(['name' => 'Company A']);

        // Create User for Company A
        \App\Models\User::create([
            'company_id' => $companyA->id,
            'name' => 'Admin User A',
            'email' => 'adminA@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        // Create Project and Tasks for Company A
        $projectA = \App\Models\Project::create(['name' => 'Project Alpha', 'company_id' => $companyA->id]);
        \App\Models\Task::create(['name' => 'Task 1', 'project_id' => $projectA->id, 'company_id' => $companyA->id]);
        \App\Models\Task::create(['name' => 'Task 2', 'project_id' => $projectA->id, 'company_id' => $companyA->id]);

        // Create Company B
        $companyB = \App\Models\Company::create(['name' => 'Company B']);

        // Create User for Company B
        \App\Models\User::create([
            'company_id' => $companyB->id,
            'name' => 'Admin User B',
            'email' => 'adminB@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        // Create Project and Tasks for Company B
        $projectB = \App\Models\Project::create(['name' => 'Project Beta', 'company_id' => $companyB->id]);
        \App\Models\Task::create(['name' => 'Task X', 'project_id' => $projectB->id, 'company_id' => $companyB->id]);
    }
}
