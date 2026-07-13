<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('courses', CourseController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('lessons', LessonController::class);
    Route::resource('comments', CommentController::class);
    Route::post('/courses/{course}/comment', [CommentController::class, 'store'])
    ->name('courses.comment');

    Route::post('/courses/{course}/buy', [OrderController::class, 'buy'])
    ->name('courses.buy');
    Route::get('/payments/{order}', [PaymentController::class, 'start'])
    ->name('payment.start');

    Route::post('/payments/{order}/verify', [PaymentController::class, 'verify'])
    ->name('payment.verify');
    Route::get('/my-courses', [OrderController::class, 'myCourses'])
    ->name('my.courses');

    Route::view('/about', 'about')->name('about');
    Route::view('/contact', 'contact')->name('contact');

});

require __DIR__.'/auth.php';
