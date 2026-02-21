<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Expense;
use App\Http\Controllers\UserExpenseController;

Route::middleware('auth')->group(function () {
    Route::get('/expenses', [UserExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [UserExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [UserExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [UserExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{expense}', [UserExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [UserExpenseController::class, 'destroy'])->name('expenses.destroy');
});


// Dashboard + filtrage dans la même route
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
