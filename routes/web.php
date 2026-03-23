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
use App\Http\Controllers\AuthController;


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


// ================= COMMON ROUTES (IMPORTANT 🔥) =================
Route::middleware(['auth'])->group(function () {

    // 👇 MOVED HERE (admin + student both can access)
    Route::get('questions/{exam}', [QuestionController::class,'index'])
        ->name('questions.index');

        
         Route::post('/exam/submit', [ExamController::class, 'submitExam'])
        ->name('exam.submit');

});


// ================= ADMIN ROUTES =================
Route::middleware(['auth', 'admin'])->group(function () {

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('attendances', AttendanceController::class);
    Route::resource('exams', ExamController::class);
    Route::resource('reports', ReportController::class);
    Route::resource('student-fields', StudentFieldController::class);

    // QUESTIONS (admin only)
    Route::get('questions/create/{exam}', [QuestionController::class,'create'])
        ->name('questions.create');

    Route::post('questions/store', [QuestionController::class,'store'])
        ->name('questions.store');

        Route::get('questions/edit/{question}', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::post('questions/update/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('questions/delete/{question}', [QuestionController::class, 'destroy'])->name('questions.delete');

    // OPTIONS
    Route::get('options/create/{question}', [OptionController::class,'create'])
        ->name('options.create');

    Route::post('options/store', [OptionController::class,'store'])
        ->name('options.store');

});


// ================= STUDENT ROUTES =================
Route::middleware(['auth', 'student'])->group(function () {

    Route::get('/student/courses', [CourseController::class, 'index']);
    Route::get('/student/exams', [ExamController::class, 'index']);
    Route::get('/student/students', [StudentController::class, 'index']);
    Route::get('/student/reports', [ReportController::class, 'studentReports'])
    ->name('student.reports');

});


// ================= LOGIN ROUTES =================
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

Route::get('/student/login', [AuthController::class, 'showStudentLogin'])->name('student.login');
Route::post('/student/login', [AuthController::class, 'studentLogin']);


// ================= DASHBOARDS =================
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth','admin']);

Route::get('/student/dashboard', function () {
    return view('student.dashboard');
})->middleware(['auth','student'])->name('student.dashboard');


// ================= RESTRICTED =================
Route::get('/restricted', function () {
    return view('restricted');
})->name('restricted');


// Authentication Routes
require __DIR__.'/auth.php';
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');