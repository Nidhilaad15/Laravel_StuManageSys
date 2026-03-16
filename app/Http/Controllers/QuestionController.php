<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Option;

class QuestionController extends Controller
{

public function index($exam_id)
{
    $exam = Exam::findOrFail($exam_id);

    $questions = Question::where('exam_id',$exam_id)
                ->with('options')
                ->get();

    return view('questions.index', compact('exam','questions'));
}
    // Show question form for a specific exam
    public function create($exam_id)
    {
        $exam = Exam::findOrFail($exam_id);

        return view('questions.create', compact('exam'));
    }


    // Store question in database
    public function store(Request $request)
{
    $request->validate([
        'exam_id' => 'required',
        'question' => 'required',
        'options' => 'required|array'
    ]);

    // Save Question
    $question = Question::create([
        'exam_id' => $request->exam_id,
        'question' => $request->question
    ]);

    // Save Options
    foreach($request->options as $option)
{
    Option::create([
        'question_id' => $question->id,
        'option_text' => $option
    ]);
}

    return redirect()->route('questions.index', $request->exam_id)
           ->with('success','Question Added Successfully');
}
}