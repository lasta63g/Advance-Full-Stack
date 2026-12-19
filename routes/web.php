
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister']);

    Route::post('/register', [AuthController::class, 'register']);

});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course Search (before resource)
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Student Data (before resource)
    Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    // Student and Course CRUD
    Route::resource('students', StudentController::class);

    Route::resource('courses', CourseController::class);

});
