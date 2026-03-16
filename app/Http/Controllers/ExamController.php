<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use App\Models\Course; 


class ExamController extends Controller
{

public function index()
{
$exams = Exam::all();
return view('exams.index',compact('exams'));
}

public function create()
{
$courses = Course::all();
return view('exams.create',compact('courses'));
}

public function store(Request $request)
{
Exam::create($request->all());
return redirect()->route('exams.index');
}

public function edit($id)
{
$exam = Exam::find($id);
$courses = Course::all();
return view('exams.edit',compact('exam','courses'));
}

public function update(Request $request,$id)
{
$exam = Exam::find($id);
$exam->update($request->all());
return redirect()->route('exams.index');
}

public function destroy($id)
{
Exam::find($id)->delete();
return redirect()->route('exams.index');
}

}