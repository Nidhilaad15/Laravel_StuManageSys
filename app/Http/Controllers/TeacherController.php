<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{

    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
{
     
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required|array',
        'phone.*' => 'required|numeric|digits:10'
    ]);

    $data = $request->all();

    // Convert phone array to comma separated string
    $data['phone'] = implode(',', $request->phone);

    if($request->hasFile('photo')){
        $photoName = time().'_'.$request->photo->getClientOriginalName();
        $request->photo->move(public_path('uploads/photos'), $photoName);
        $data['photo'] = $photoName;
    }

    if($request->hasFile('document')){
        $docName = time().'_'.$request->document->getClientOriginalName();
        $request->document->move(public_path('uploads/documents'), $docName);
        $data['document'] = $docName;
    }

    Teacher::create($data);

    return redirect('/teachers');
}

public function show($id)
{
    $teacher = Teacher::find($id);
    return view('teachers.show', compact('teacher'));
}

    public function edit($id)
    {
        $teacher = Teacher::find($id);
        return view('teachers.edit', compact('teacher'));
    }

   public function update(Request $request, $id)
{

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required|array',
        'phone.*' => 'required|numeric|digits:10'
    ]);

    $teacher = Teacher::find($id);

    $data = $request->all();

    // Convert phone array to comma separated string
    $data['phone'] = implode(',', $request->phone);

    if($request->hasFile('photo')){
        $photoName = time().'_'.$request->photo->getClientOriginalName();
        $request->photo->move(public_path('uploads/photos'), $photoName);
        $data['photo'] = $photoName;
    }

    if($request->hasFile('document')){
        $docName = time().'_'.$request->document->getClientOriginalName();
        $request->document->move(public_path('uploads/documents'), $docName);
        $data['document'] = $docName;
    }

    $teacher->update($data);

    return redirect('/teachers');
}
    public function destroy($id)
    {
        $teacher = Teacher::find($id);
        $teacher->delete();
        return redirect()->route('/teachers');
    }
}