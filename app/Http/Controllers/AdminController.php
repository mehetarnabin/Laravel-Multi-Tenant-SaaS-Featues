<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Project;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers    = User::withoutGlobalScopes()->count();
        $totalCompanies = Company::count();
        $totalProjects  = Project::withoutGlobalScopes()->count();
        $adminUsers     = User::withoutGlobalScopes()->where('is_admin', true)->count();

        $companies = Company::withCount([
            'users' => fn($q) => $q->withoutGlobalScopes(),
        ])->get();

        $recentUsers = User::withoutGlobalScopes()
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCompanies',
            'totalProjects',
            'adminUsers',
            'companies',
            'recentUsers'
        ));
    }

    public function makeAdmin(User $user)
    {
        User::withoutGlobalScopes()->where('id', $user->id)->update(['is_admin' => true]);
        return back()->with('success', "User {$user->name} is now an admin.");
    }

    public function revokeAdmin(User $user)
    {
        User::withoutGlobalScopes()->where('id', $user->id)->update(['is_admin' => false]);
        return back()->with('success', "Admin revoked for {$user->name}.");
    }
}
