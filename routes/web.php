<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\LabController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\TeacherWorkController;
use App\Http\Controllers\Admin\StudentWorkController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\FooterController;

// Public routes
Route::get('/', [PublicController::class, 'index']);
Route::get('/test', [PublicController::class, 'index']);

// Authentication (simple session based)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Program management (single program) - requires authentication
Route::middleware('auth')->group(function () {
	// show edit form for the single program
	Route::get('program', [ProgramController::class, 'edit'])->name('program.edit');
	// update the single program
	Route::post('program', [ProgramController::class, 'update'])->name('program.update');

	// News management
	Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
		Route::resource('news', NewsController::class);
		Route::resource('sliders', SliderController::class);
		Route::resource('careers', CareerController::class);
		Route::resource('teachers', TeacherController::class);
		Route::resource('labs', LabController::class);
		Route::resource('activities', ActivityController::class);
		Route::resource('teacher_works', TeacherWorkController::class);
		Route::resource('student_works', StudentWorkController::class);
		Route::resource('alumni', AlumniController::class);
		Route::resource('videos', VideoController::class);
	});
	
	// Footer management
	Route::get('admin/footer', [FooterController::class, 'edit'])->name('admin.footer.edit');
	Route::post('admin/footer', [FooterController::class, 'update'])->name('admin.footer.update');
	
});
