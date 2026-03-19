<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;
use App\Models\StudentField;
use App\Models\StudentFieldValue;

class StudentController extends Controller
{

    public function index()
{
    // Check role
    if (trim(strtolower(auth()->user()->role)) == 'admin') {
        
        // Admin → see all students
        $students = Student::all();

    } else {

        // Student → see only their own data (by email)
        $students = Student::where('email', auth()->user()->email)->get();
    }

    return view('students.index', compact('students'));
}



public function create()
{
    $courses = Course::all();

    $fields = StudentField::where('active',1)
    ->with('options')
                ->orderBy('field_order')
                ->get();

    return view('students.create', compact('courses','fields'));
}

   public function store(Request $request)
{
    // Validation
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'course_id' => 'required',
        'phone' => 'required|array',
        'phone.*' => 'required|numeric|digits:10'
    ]);

    $data = $request->all();

    // Convert phone array to string
    $data['phone'] = implode(',', $request->phone);

    // ✅ ADD THIS LINE (VERY IMPORTANT 🔥)
    $data['user_id'] = auth()->id();

    // Photo Upload
    if($request->hasFile('photo')){
        $photoName = time().'_'.$request->photo->getClientOriginalName();
        $request->photo->move(public_path('uploads/photos'), $photoName);
        $data['photo'] = $photoName;
    }

    // Document Upload
    if($request->hasFile('document')){
        $docName = time().'_'.$request->document->getClientOriginalName();
        $request->document->move(public_path('uploads/documents'), $docName);
        $data['document'] = $docName;
    }

    Student::create($data);

    return redirect('/students');
}

   

   public function edit($id)
{
    $student = Student::findOrFail($id);

    $courses = Course::all();

    // dynamic fields created by admin
    $fields = StudentField::where('active',1)
                ->with('options')
                ->orderBy('field_order')
                ->get();

    //  saved values of those fields for this student
    $fieldValues = StudentFieldValue::where('student_id',$id)
                    ->pluck('value','field_id');

    return view('students.edit', compact(
        'student',
        'courses',
        'fields',
        'fieldValues'
    ));
}

    public function show($id)
{
    $student = Student::find($id);
    return view('students.show', compact('student'));
}

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required|array',
        'phone.*' => 'required|numeric|digits:10'
    ]);

    $student = Student::findOrFail($id);

    // Convert phone array to comma separated string
    $phoneNumbers = implode(',', $request->phone);

    $data = [
        'name' => $request->name,
        'last_name' => $request->last_name,
        'dob' => $request->dob,
        'email' => $request->email,
        'phone' => $phoneNumbers,
        'course_id' => $request->course_id,
        'mother_name' => $request->mother_name,
        'father_name' => $request->father_name,
        'mother_occu' => $request->mother_occu,
        'father_occu' => $request->father_occu,
        'address' => $request->address
    ];

    // Photo Update
    if ($request->hasFile('photo')) {
        $photoName = time().'_'.$request->photo->getClientOriginalName();
        $request->photo->move(public_path('uploads/photos'), $photoName);
        $data['photo'] = $photoName;
    }

    // Document Update
    if ($request->hasFile('document')) {
        $docName = time().'_'.$request->document->getClientOriginalName();
        $request->document->move(public_path('uploads/documents'), $docName);
        $data['document'] = $docName;
    }

    // Update student main data
    $student->update($data);

    //  Update dynamic custom fields
    if($request->fields){

        foreach($request->fields as $field_id => $value){

            StudentFieldValue::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'field_id' => $field_id
                ],
                [
                    'value' => $value
                ]
            );

        }

    }

    return redirect()->route('students.index')
            ->with('success','Student updated successfully');
}

    public function destroy($id)
    {
        $student = Student::find($id);
        $student->delete();

        return redirect('/students');
    }
}