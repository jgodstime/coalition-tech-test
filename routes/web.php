<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskOrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tasks');

Route::patch('/tasks/order', [TaskOrderController::class, 'update'])->name('tasks.order.update');
Route::resource('tasks', TaskController::class)->except(['create', 'show']);

Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
