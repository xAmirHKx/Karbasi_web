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


/*
|--------------------------------------------------------------------------
| صفحات عمومی
|--------------------------------------------------------------------------
*/

Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');


Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



/*
|--------------------------------------------------------------------------
| صفحات نیازمند ورود
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {


    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // مدیریت دوره‌ها
    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');

    Route::get('/courses/{course}', [CourseController::class, 'show'])
        ->name('courses.show');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
        ->name('courses.edit');

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->name('courses.update');

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');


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
});

require __DIR__.'/auth.php';
