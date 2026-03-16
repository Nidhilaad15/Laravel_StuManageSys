<?php

use Illuminate\Support\Facades\Route;

use App\Models\Student;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\Attendance;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\StudentFieldController;


// Default Route

Route::get('/', function () {
    return redirect()->route('login');
});


// Dashboard

Route::get('/dashboard', function () {

    $totalStudents = Student::count();
    $totalCourses = Course::count();
    $totalTeachers = Teacher::count();
    $totalAttendance = Attendance::count();

    $students = Student::latest()->take(5)->get();

    return view('dashboard', compact(
        'totalStudents',
        'totalCourses',
        'totalTeachers',
        'totalAttendance',
        'students'
    ));

})->middleware('auth')->name('dashboard');



// Modules

Route::middleware('auth')->group(function () {

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('attendances', AttendanceController::class);
    Route::resource('exams', ExamController::class);
    Route::resource('reports', ReportController::class);
    Route::resource('student-fields', StudentFieldController::class);


    // QUESTIONS ROUTES

    // View questions of an exam
    Route::get('questions/{exam}', [QuestionController::class,'index'])
        ->name('questions.index');

    // Add question form
    Route::get('questions/create/{exam}', [QuestionController::class,'create'])
        ->name('questions.create');

    // Save question
    Route::post('questions/store', [QuestionController::class,'store'])
        ->name('questions.store');


    // OPTIONS ROUTES 

    Route::get('options/create/{question}', [OptionController::class,'create'])
        ->name('options.create');

    Route::post('options/store', [OptionController::class,'store'])
        ->name('options.store');

});


// Authentication Routes

require __DIR__.'/auth.php';
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');