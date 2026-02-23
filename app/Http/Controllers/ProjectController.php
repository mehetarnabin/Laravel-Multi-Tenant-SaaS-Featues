<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     * 
     * Requirement: Controller Cleanliness - No manual filtering for company_id.
     */
    public function index()
    {
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load('tasks');
        return view('projects.show', compact('project'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // company_id is auto-scoped via TenantScope and set via auth middleware
        Project::create([
            'name' => $request->name,
            'company_id' => auth()->user()->company_id,
            'status' => Project::STATUS_ACTIVE,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }

    public function updateStatus(Project $project, \Illuminate\Http\Request $request)
    {
        $request->validate([
            'status' => 'required|string|in:active,on_hold,completed',
        ]);

        $project->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Project status updated!');
    }
}
