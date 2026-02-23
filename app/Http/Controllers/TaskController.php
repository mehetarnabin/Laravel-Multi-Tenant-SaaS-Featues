<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Auto-scoping: We don't take company_id from request.
        // The TenantScope will allow us to find the project only if it belongs to the user's company.
        // We then create the task linked to that project.

        $project->tasks()->create([
            'name' => $request->name,
            'company_id' => auth()->user()->company_id, // Explicitly set to ensure it's correct
        ]);

        return back()->with('success', 'Task created successfully!');
    }
}
