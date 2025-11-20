<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->prefix('tasks')->name('tasks.')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->middleware('permission:tasks.view.all|tasks.view.own');
    Route::post('/', [TaskController::class, 'store'])->middleware('permission:tasks.create');
    Route::put('/{task}', [TaskController::class, 'update'])->middleware('permission:tasks.edit.all|tasks.edit.own');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->middleware('permission:tasks.delete.all|tasks.delete.own');
});

require __DIR__.'/settings.php';
