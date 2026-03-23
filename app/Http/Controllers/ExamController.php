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

public function submitExam(Request $request)
{
    // 🔒 STEP 1: Check if already attempted
    $alreadyAttempted = \App\Models\Report::where('student_id', auth()->id())
                        ->where('exam_id', $request->exam_id)
                        ->exists();

    if ($alreadyAttempted) {
        return redirect()->back()
               ->with('error', 'You have already attempted this exam.');
    }

    // ✅ STEP 2: Calculate score
    $score = 0;

    foreach ($request->answers as $question_id => $option_id) {

        // Find correct option
        $correct = \App\Models\Option::where('question_id', $question_id)
                    ->where('is_correct', 1)
                    ->first();

        // Compare with student answer
        if ($correct && $correct->id == $option_id) {
            $score++;
        }
    }

    // ✅ STEP 3: Save result
    \App\Models\Report::create([
        'student_id' => auth()->id(),
        'exam_id' => $request->exam_id,
        'marks_obtained' => $score
    ]);

    // ✅ STEP 4: Redirect (FIXED for student)
    return redirect()->route('student.dashboard')
           ->with('success', 'Exam submitted successfully! Your score: '.$score);
}

public function destroy($id)
{
Exam::find($id)->delete();
return redirect()->route('exams.index');
}

}