<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;


use App\Models\Student;
use App\Models\Exam;


class ReportController extends Controller
{

public function index()
{
$reports = Report::all();
return view('reports.index', compact('reports'));
}

public function create()
{
$students = Student::all();
$exams = Exam::all();
return view('reports.create', compact('students','exams'));
}

public function store(Request $request)
{
Report::create($request->all());
return redirect()->route('reports.index');
}

public function studentReports()
{
    $reports = \App\Models\Report::where('student_id', auth()->id())
                ->with('exam')
                ->get();

    return view('reports.student', compact('reports'));
}

public function edit($id)
{
$report = Report::find($id);
$students = Student::all();
$exams = Exam::all();
return view('reports.edit', compact('report','students','exams'));
}

public function update(Request $request,$id)
{
$report = Report::find($id);
$report->update($request->all());
return redirect()->route('reports.index');
}

public function destroy($id)
{
Report::find($id)->delete();
return redirect()->route('reports.index');
}

}