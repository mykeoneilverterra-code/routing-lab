<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/greet/{name}', function ($name) {
    return 'Hello, ' . $name . '!';
});


Route::get('/course/{level?}', function ($level = null) {

    $currentLevel = $level ?? 'beginner';

    return 'Course level: ' . $currentLevel;
});


Route::view('/contact', 'contact')
    ->name('contact.show');


Route::get('/support', function () {
    return redirect()->route('contact.show');
});


Route::view('/feedback', 'feedback');


Route::post('/feedback', function () {

    $response = 'Feedback received';

    return $response;
});


Route::delete('/feedback/{id}', function ($id) {

    return 'Feedback ' . $id . ' deleted';
});


Route::get(
    '/controller/courses',
    [CourseController::class, 'index']
);


Route::group([
    'prefix' => 'instructor',
    'as' => 'instructor.',
    'middleware' => 'throttle:10,1'
], function () {

    Route::get('/dashboard', function () {
        return 'Instructor dashboard';
    })->name('dashboard');

    Route::get('/courses', function () {
        return 'Instructor courses';
    })->name('courses.index');

});