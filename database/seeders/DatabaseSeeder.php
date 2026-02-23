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
        // Stable Admin for Company A
        $companyA = \App\Models\Company::factory()->create(['name' => 'Company A']);
        \App\Models\User::factory()->create([
            'company_id' => $companyA->id,
            'name' => 'Admin User A',
            'email' => 'adminA@example.com',
            'is_admin' => true,
        ]);

        // Stable Admin for Company B
        $companyB = \App\Models\Company::factory()->create(['name' => 'Company B']);
        \App\Models\User::factory()->create([
            'company_id' => $companyB->id,
            'name' => 'Admin User B',
            'email' => 'adminB@example.com',
            'is_admin' => true,
        ]);

        \App\Models\Company::factory(3)->create()->each(function ($company) {
            // Create user for each company
            \App\Models\User::factory()->create([
                'company_id' => $company->id,
                'email' => strtolower(preg_replace('/[^A-Za-z0-9]/', '.', $company->name)) . '@example.com',
            ]);
        });

        // Populate all companies with projects and tasks
        \App\Models\Company::all()->each(function ($company) {
            \App\Models\Project::factory(rand(2, 4))->create([
                'company_id' => $company->id,
            ])->each(function ($project) use ($company) {
                \App\Models\Task::factory(rand(5, 10))->create([
                    'project_id' => $project->id,
                    'company_id' => $company->id,
                ]);
            });
        });
    }
}
