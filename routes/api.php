<?php

use App\Http\Controllers\API\ProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/projects', [ProjectController::class, 'store'])->name('create_project');

Route::post('/projects/{project}/checks', [ProjectController::class, 'project_check'])->name('check_project');



Route::patch('/checks/{check}/complete', [ProjectController::class, 'mark_completed'])->name('mark_completed');