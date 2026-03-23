<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Option;

class QuestionController extends Controller
{

    // ================= VIEW QUESTIONS =================
    public function index($exam_id)
    {
        $exam = Exam::findOrFail($exam_id);

        $questions = Question::where('exam_id',$exam_id)
                    ->with('options')
                    ->get();

        return view('questions.index', compact('exam','questions'));
    }


    // ================= CREATE =================
    public function create($exam_id)
    {
        // 🔐 Admin protection
        if (trim(strtolower(auth()->user()->role)) != 'admin') {
            return redirect()->route('restricted');
        }

        $exam = Exam::findOrFail($exam_id);

        return view('questions.create', compact('exam'));
    }


    // ================= STORE =================
    public function store(Request $request)
    {
        // 🔐 Admin protection
        if (trim(strtolower(auth()->user()->role)) != 'admin') {
            return redirect()->route('restricted');
        }

        $request->validate([
            'exam_id' => 'required',
            'question' => 'required',
            'options' => 'required|array',
            'correct' => 'required'
        ],
       [
    'correct.required' => 'Please select the correct answer'
]);

        // Save Question
        $question = Question::create([
            'exam_id' => $request->exam_id,
            'question' => $request->question
        ]);

        // Save Options
        foreach($request->options as $index => $option)
{
    Option::create([
        'question_id' => $question->id,
        'option_text' => $option,
        'is_correct' => ($request->correct != null && $request->correct == $index) ? 1 : 0
    ]);
}

        return redirect()->route('questions.index', $request->exam_id)
               ->with('success','Question Added Successfully');
    }


    // ================= EDIT =================
    public function edit($id)
    {
        // 🔐 Admin protection
        if (trim(strtolower(auth()->user()->role)) != 'admin') {
            return redirect()->route('restricted');
        }

        $question = Question::with('options')->findOrFail($id);

        return view('questions.edit', compact('question'));
    }


    // ================= UPDATE =================
   public function update(Request $request, $id)
{
    // 🔐 Admin check
    if (trim(strtolower(auth()->user()->role)) != 'admin') {
        return redirect()->route('restricted');
    }

    $request->validate([
        'question' => 'required',
        'options' => 'required|array'
    ]);

    $question = Question::findOrFail($id);

    // ✅ Update question text
    $question->update([
        'question' => $request->question
    ]);

    // ✅ Update options text
    foreach ($request->options as $key => $optionText) {
        
        $option = Option::find($key); // key = option id
        
        if ($option) {
            $option->update([
                'option_text' => $optionText
            ]);
        }
    }

    // 🔥 NEW: HANDLE CORRECT ANSWER

    // Step 1: Reset all options
    Option::where('question_id', $question->id)->update([
        'is_correct' => 0
    ]);

    // Step 2: Set selected option as correct
    if ($request->correct) {
        Option::where('id', $request->correct)->update([
            'is_correct' => 1
        ]);
    }

    return redirect()->route('questions.index', $question->exam_id)
           ->with('success','Question Updated Successfully');
}


    // ================= DELETE =================
    public function destroy($id)
    {
        // 🔐 Admin protection
        if (trim(strtolower(auth()->user()->role)) != 'admin') {
            return redirect()->route('restricted');
        }

        $question = Question::findOrFail($id);

        // Delete related options first
        Option::where('question_id', $question->id)->delete();

        $question->delete();

        return redirect()->back()->with('success','Question Deleted Successfully');
    }

}