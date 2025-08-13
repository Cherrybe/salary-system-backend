<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalaryController;
// use App\Http\Middleware\AdminMiddleware;

Route::post('/salaries', [SalaryController::class, 'store']); // User view
Route::get('/salaries', [SalaryController::class, 'index']);    // View all
Route::put('/salaries/{id}', [SalaryController::class, 'update']); // Update
Route::delete('/salaries/{id}', [SalaryController::class, 'destroy']); // Delete

// admin route
// Route::middleware(['auth:api', AdminMiddleware::class])->group(function () {
//     Route::get('/salaries', [SalaryController::class, 'index']);    // View all
//     Route::put('/salaries/{id}', [SalaryController::class, 'update']); // Update
//     Route::delete('/salaries/{id}', [SalaryController::class, 'destroy']); // Delete
// });
