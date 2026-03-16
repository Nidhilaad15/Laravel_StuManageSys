<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course; 

class AttendanceController extends Controller
{

   public function index()
{
    $attendances = Attendance::with('student')->get();

    return view('attendances.index', compact('attendances'));
}

    public function create()
    {
        $students = Student::all();
        return view('attendances.create', compact('students'));
    }

    public function store(Request $request)
    {
        Attendance::create($request->all());
        return redirect()->route('attendances.index');
    }

    public function edit($id)
    {
        $attendance = Attendance::find($id);
        $students = Student::all();
        return view('attendances.edit', compact('attendance','students'));
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::find($id);
        $attendance->update($request->all());
        return redirect()->route('attendances.index');
    }

    public function destroy($id)
    {
        Attendance::find($id)->delete();
        return redirect()->route('attendances.index');
    }
}