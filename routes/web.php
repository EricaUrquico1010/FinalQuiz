<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::view('about', 'about')->name('about');

    Route::get('users', [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    // Student management (read/write)
    Route::get('student', [\App\Http\Controllers\studentmngtController::class, 'index'])->name('student.index');
    Route::get('student/add', [\App\Http\Controllers\addstuController::class, 'add'])->name('student.add');
    Route::post('student', [\App\Http\Controllers\studentmngtController::class, 'store'])->name('student.store');
    Route::put('student/{student}', [\App\Http\Controllers\studentmngtController::class, 'update'])->name('student.update');
    Route::delete('student/{student}', [\App\Http\Controllers\studentmngtController::class, 'destroy'])->name('student.destroy');
    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

