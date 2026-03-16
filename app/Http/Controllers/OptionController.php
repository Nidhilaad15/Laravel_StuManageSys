<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Option;

class OptionController extends Controller
{

    // Show option form
    public function create($question_id)
    {
        $question = Question::findOrFail($question_id);

        return view('options.create', compact('question'));
    }

    // Store options
    public function store(Request $request)
    {

        foreach($request->options as $key => $option)
        {

            Option::create([
                'question_id' => $request->question_id,
                'option_text' => $option,
                'is_correct' => $request->correct == $key
            ]);

        }

        return redirect()->back()->with('success','Options Added Successfully');

    }

}