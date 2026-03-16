@php
$phones = explode(',', $student->phone);
@endphp

@extends('layouts.app')

@section('content')

<div class="container">

<h3 class="mb-4">Edit Student</h3>

<form action="{{ route('students.update',$student->id) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="row">

<div class="col-md-6 mb-3">
<label>First Name</label>
<input type="text" name="name" class="form-control" value="{{ $student->name }}">
</div>

<div class="col-md-6 mb-3">
<label>Last Name</label>
<input type="text" name="last_name" class="form-control" value="{{ $student->last_name }}">
</div>

<div class="col-md-6 mb-3">
<label>Date of Birth</label>
<input type="date" name="dob" class="form-control" value="{{ $student->dob }}">
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="{{ $student->email }}">
</div>

<div class="col-md-6 mb-3">
<label>Phone Numbers</label>

<div id="phone-container">

@foreach($phones as $phone)

<div class="phone-field mb-2">

<input type="text" name="phone[]" value="{{ $phone }}" class="form-control">

<button type="button" onclick="removePhone(this)" class="btn btn-danger btn-sm mt-1">
Remove
</button>

</div>

@endforeach

</div>

<button type="button" onclick="addPhone()" class="btn btn-success mt-2">
Add Phone
</button>
</div>

<div class="col-md-6 mb-3">

<label>Course</label>

<select name="course_id" class="form-control">

<option value="">Select Course</option>

@foreach($courses as $course)

<option value="{{ $course->id }}"
{{ $student->course_id == $course->id ? 'selected' : '' }}>

{{ $course->course_name }}

</option>

@endforeach

</select>

</div>


<div class="col-md-6 mb-3">
<label>Mother Name</label>
<input type="text" name="mother_name" class="form-control" value="{{ $student->mother_name }}">
</div>

<div class="col-md-6 mb-3">
<label>Father Name</label>
<input type="text" name="father_name" class="form-control" value="{{ $student->father_name }}">
</div>

<div class="col-md-6 mb-3">
<label>Mother Occupation</label>
<input type="text" name="mother_occu" class="form-control" value="{{ $student->mother_occu }}">
</div>

<div class="col-md-6 mb-3">
<label>Father Occupation</label>
<input type="text" name="father_occu" class="form-control" value="{{ $student->father_occu }}">
</div>

<div class="col-12 mb-3">
<label>Address</label>
<textarea name="address" class="form-control">{{ $student->address }}</textarea>
</div>

<!-- Dynamic Custom Fields -->
<h5 class="mt-4 mb-3 text-primary">Additional Information</h5>

@foreach($fields as $field)

<div class="col-md-6 mb-3">

<label class="form-label">{{ $field->field_name }}</label>

@php
$value = $fieldValues[$field->id] ?? '';
@endphp

@if($field->field_type == 'text')

<input type="text"
name="fields[{{ $field->id }}]"
class="form-control"
value="{{ $value }}">

@elseif($field->field_type == 'number')

<input type="number"
name="fields[{{ $field->id }}]"
class="form-control"
value="{{ $value }}">

@elseif($field->field_type == 'date')

<input type="date"
name="fields[{{ $field->id }}]"
class="form-control"
value="{{ $value }}">

@elseif($field->field_type == 'checkbox')

<input type="checkbox"
name="fields[{{ $field->id }}]"
value="Yes"
{{ $value == 'Yes' ? 'checked' : '' }}>

@elseif($field->field_type == 'dropdown')

<select name="fields[{{ $field->id }}]" class="form-control">

<option value="">Select {{ $field->field_name }}</option>

@foreach($field->options as $option)

<option value="{{ $option->option_value }}"
{{ $value == $option->option_value ? 'selected' : '' }}>

{{ $option->option_value }}

</option>

@endforeach

</select>

@endif

</div>

@endforeach

<div class="col-md-6 mb-3">
<label>Photo</label>
<input type="file" name="photo" class="form-control">

@if($student->photo)
<img src="{{ asset('uploads/photos/'.$student->photo) }}" width="100" class="mt-2">
@endif
</div>

<div class="col-md-6 mb-3">
<label>Document</label>
<input type="file" name="document" class="form-control">

@if($student->document)
<a href="{{ asset('uploads/documents/'.$student->document) }}" target="_blank">
View Current Document
</a>
@endif
</div>

</div>

<button type="submit" class="btn btn-primary">Update Student</button>

</form>

</div>

<script>

function addPhone() {

    let container = document.getElementById('phone-container');

    let div = document.createElement("div");
    div.className = "phone-field mb-2";

    let input = document.createElement("input");
    input.type = "text";
    input.name = "phone[]";
    input.placeholder = "Enter phone number";
    input.className = "form-control";

    let button = document.createElement("button");
    button.type = "button";
    button.innerHTML = "Remove";
    button.className = "btn btn-danger btn-sm mt-1";

    button.onclick = function(){
        div.remove();
    };

    div.appendChild(input);
    div.appendChild(button);

    container.appendChild(div);

}

function removePhone(button) {
    button.parentElement.remove();
}

</script>

@endsection