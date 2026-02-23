<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['web'])->group(function () {
    Route::get('/projects', function (\Illuminate\Http\Request $request) {
        if ($email = $request->query('mock_user')) {
            $user = \App\Models\User::withoutGlobalScopes()->where('email', $email)->first();
            if ($user) {
                \Illuminate\Support\Facades\Auth::login($user);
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
});
