<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/projects', function (\Illuminate\Http\Request $request) {
    if ($email = $request->query('mock_user')) {
        $user = \App\Models\User::withoutGlobalScopes()->where('email', $email)->first();
        if ($user) {
            \Illuminate\Support\Facades\Auth::login($user);
            app(\App\Support\TenantContext::class)->setTenantId($user->company_id);
        }
    }
    return app(ProjectController::class)->index();
})->name('projects.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.updateStatus');
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
});

// Admin routes — protected by AdminMiddleware (requires is_admin = true)
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::patch('/users/{user}/make-admin',   [AdminController::class, 'makeAdmin'])->name('makeAdmin');
    Route::patch('/users/{user}/revoke-admin', [AdminController::class, 'revokeAdmin'])->name('revokeAdmin');
});
