<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\GradeAdminController;
use App\Http\Controllers\admin\StudentAdminController;
use App\Http\Controllers\admin\DepartmentAdminController;
use App\Http\Controllers\admin\ContactAdminController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route untuk client/user
Route::get('/home', [HomeController::class, 'index']);
Route::get('/contact', [ContactController::class, 'contact']);
Route::get('/students', [StudentController::class, 'students']);
Route::get('/grades', [GradeController::class, 'grades']);
Route::get('/departments', [DepartmentController::class, 'departments']);
Route::get('/contact-admin', [ContactAdminController::class, 'index']);

// Route untuk admin pages
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index']);

    // CRUD Students
    Route::controller(StudentAdminController::class)->group(function () {
        Route::get('/students', 'index')->name('admin.students.index');
        Route::get('/students/create', 'create')->name('admin.students.create');
        Route::post('/students/store', 'store')->name('admin.students.store');
        Route::get('/students/edit/{id}', 'edit')->name('admin.students.edit');
        Route::put('/students/update/{id}', 'update')->name('admin.students.update');
        Route::delete('/students/delete/{id}', 'destroy')->name('admin.students.destroy');
    });

    // CRUD Grades
    Route::controller(GradeAdminController::class)->group(function () {
        Route::get('/grades', 'index')->name('admin.grades.index');
        Route::get('/grades/create', 'create')->name('admin.grades.create');
        Route::post('/grades/store', 'store')->name('admin.grades.store');
        Route::get('/grades/edit/{id}', 'edit')->name('admin.grades.edit');
        Route::put('/grades/update/{id}', 'update')->name('admin.grades.update');
        Route::delete('/grades/delete/{id}', 'destroy')->name('admin.grades.destroy');
    });

    // CRUD Departments
    Route::controller(DepartmentAdminController::class)->group(function () {
        Route::get('/departments', 'index')->name('admin.departments.index');
        Route::get('/departments/create', 'create')->name('admin.departments.create');
        Route::post('/departments/store', 'store')->name('admin.departments.store');
        Route::get('/departments/edit/{id}', 'edit')->name('admin.departments.edit');
        Route::put('/departments/update/{id}', 'update')->name('admin.departments.update');
        Route::delete('/departments/delete/{id}', 'destroy')->name('admin.departments.destroy');
    });

    // Route AJAX untuk mendapatkan department berdasarkan grade
    Route::get('/get-departments/{gradeId}', [StudentAdminController::class, 'getDepartmentsByGrade']);
});




