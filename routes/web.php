<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StoreStudentController;
use App\Http\Controllers\CreateController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\GradeAdminController;
use App\Http\Controllers\admin\StudentAdminController;
use App\Http\Controllers\admin\DepartmentAdminController;
use App\Http\Controllers\admin\ContactAdminController;

// Route halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route untuk client/user
Route::get('/home', [HomeController::class, 'index']);
Route::get('/contact', [ContactController::class, 'contact']);
Route::get('/students', [StudentController::class, 'students']);
Route::get('/create', [CreateController::class, 'index']);
Route::post('/students', [StoreStudentController::class, 'store']);
Route::get('/grades', [GradeController::class, 'grades']);
Route::get('/departments', [DepartmentController::class, 'departments']);
Route::get('/students/create', [CreateController::class, 'index'])->name('student.create');

// Route untuk admin pages
Route::get('/student-admin', [StudentAdminController::class, 'index']);
Route::get('/grade-admin', [GradeAdminController::class, 'index']);
Route::get('/department-admin', [DepartmentAdminController::class, 'index']);
Route::get('/contact-admin', [ContactAdminController::class, 'index']);

// Route admin CRUD
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index']);

    // CRUD Students
    Route::controller(StudentAdminController::class)->group(function () {
        Route::get('/students', 'index');
        Route::get('/students/create', 'create');
        Route::post('/students/store', 'store');
        Route::get('/students/edit/{id}', 'edit');
        Route::put('/students/update/{id}', 'update');
        Route::delete('/students/delete/{id}', 'destroy');
    });

    // CRUD Grades
    Route::controller(GradeAdminController::class)->group(function () {
        Route::get('/grades', 'index')->name('grades.index'); 
        Route::get('/grades/create', 'create');
        Route::post('/grades/store', 'store');
        Route::get('/grades/edit/{id}', 'edit');
        Route::put('/grades/update/{id}', 'update');
        Route::delete('/grades/delete/{id}', 'destroy');
    });

    // CRUD Departments
    Route::controller(DepartmentAdminController::class)->group(function () {
        Route::get('/departments', 'index');
        Route::get('/departments/create', 'create');
        Route::post('/departments/store', 'store');
        Route::get('/departments/edit/{id}', 'edit');
        Route::put('/departments/update/{id}', 'update');
        Route::delete('/departments/delete/{id}', 'destroy');
    });
});
