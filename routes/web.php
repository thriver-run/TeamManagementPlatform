<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Pest\Configuration\Project;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource("projects", ProjectController::class);
    // Task management routes
    Route::post('projects/{project}/tasks', [ProjectController::class, 'storeTask'])
        ->name('projects.tasks.store');

    Route::put('projects/{project}/tasks/{task}', [ProjectController::class, 'updateTask'])
        ->name('projects.tasks.update');

    Route::delete('projects/{project}/tasks/{task}', [ProjectController::class, 'destroyTask'])
        ->name('projects.tasks.destroy');

    Route::put('projects/{project}/tasks/{task}/status', [ProjectController::class, 'updateTaskStatus'])
        ->name('projects.tasks.updateStatus');
});


require __DIR__ . '/auth.php';
