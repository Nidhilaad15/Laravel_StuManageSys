<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {

        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalTeachers = Teacher::count();
        $totalAttendance = Attendance::count();

        // Student list for dashboard (ascending order)
        $students = Student::with('course')
                    ->orderBy('id','asc')
                    ->take(5)
                    ->get();

        return view('dashboard', compact(
            'totalStudents',
            'totalCourses',
            'totalTeachers',
            'totalAttendance',
            'students'
        ));
    }
}