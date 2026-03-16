<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentField;
use App\Models\StudentFieldOption;

class StudentFieldController extends Controller
{

public function index()
{
    $fields = StudentField::orderBy('field_order')->get();
    return view('student_fields.index', compact('fields'));
}

public function create()
{
    return view('student_fields.create');
}

public function store(Request $request)
{

$field = StudentField::create([
'field_name'=>$request->field_name,
'field_type'=>$request->field_type,
'required'=>$request->required ?? 0,
'active'=>$request->active ?? 1,
'field_order'=>$request->field_order
]);

if($request->field_type == 'dropdown')
{

$options = explode(',', $request->options);

foreach($options as $option)
{

StudentFieldOption::create([
'field_id'=>$field->id,
'option_value'=>$option
]);

}

}

return redirect()->route('student-fields.index')->with('success','Field created successfully');

}

public function edit($id)
{
    $field = StudentField::findOrFail($id);
    return view('student_fields.edit', compact('field'));
}

public function update(Request $request,$id)
{

$field = StudentField::findOrFail($id);

$field->update([
'field_name'=>$request->field_name,
'field_type'=>$request->field_type,
'required'=>$request->required,
'active'=>$request->active,
'field_order'=>$request->field_order
]);

return redirect()->route('student-fields.index')
->with('success','Field updated successfully');

}

public function destroy($id)
{
    $field = StudentField::findOrFail($id);
    $field->delete();

    return redirect()->route('student-fields.index')
           ->with('success','Field deleted successfully');
}

}