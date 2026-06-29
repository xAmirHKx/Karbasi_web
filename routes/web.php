<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
});

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return redirect('/courses');
});

Route::middleware(['auth'])->group(function () {

    Route::resource('courses', CourseController::class);

    Route::resource('categories', CategoryController::class);

    Route::resource('lessons', LessonController::class);

    Route::resource('comments', CommentController::class);

});

require __DIR__.'/auth.php';
