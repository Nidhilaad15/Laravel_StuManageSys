
<!-- <h2>Add Student</h2>

<form action="/students" method="POST">
@csrf

<input type="text" name="name" placeholder="Name"><br><br>
<input type="email" name="email" placeholder="Email"><br><br>
<input type="text" name="course" placeholder="Course"><br><br>
<input type="text" name="phone" placeholder="Phone"><br><br>

<button type="submit">Save</button>

</form> -->
@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-primary text-white">
<h4 class="mb-0">Add New Student</h4>
</div>

<div class="card-body">

<form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">

@csrf

<div class="row">

<!-- Personal Information -->
<h5 class="mb-3 text-primary">Personal Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">First Name</label>
<input type="text" name="name" class="form-control" placeholder="Enter first name">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Last Name</label>
<input type="text" name="last_name" class="form-control" placeholder="Enter last name">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Date of Birth</label>
<input type="date" name="dob" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" placeholder="Enter email">
</div>

<div class="col-md-6 mb-3">
<label>Phone Numbers</label>

<div id="phone-container">

    <div class="phone-field">
        <input type="text" name="phone[]" class="form-control mb-2" placeholder="Enter phone number">

        <button type="button" onclick="removePhone(this)" class="btn btn-danger btn-sm">
            Remove
        </button>
    </div>

</div>

<button type="button" onclick="addPhone()" class="btn btn-success mt-2">
    Add Phone
</button>
</div>

<div class="col-md-6 mb-3">

<label>Select Course</label>

<select name="course_id" class="form-control">

<option value="">Select Course</option>

@foreach($courses as $course)

<option value="{{ $course->id }}">
    {{ $course->course_name }}
</option>

@endforeach

</select>

</div>

<!-- Parent Information -->
<h5 class="mt-4 mb-3 text-primary">Parent Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Mother Name</label>
<input type="text" name="mother_name" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Father Name</label>
<input type="text" name="father_name" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Mother Occupation</label>
<input type="text" name="mother_occu" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Father Occupation</label>
<input type="text" name="father_occu" class="form-control">
</div>

<!-- Address -->
<h5 class="mt-4 mb-3 text-primary">Address</h5>

<div class="col-12 mb-3">
<label class="form-label">Address</label>
<textarea name="address" class="form-control" rows="3"></textarea>
</div>

<!-- Dynamic Custom Fields -->
<h5 class="mt-4 mb-3 text-primary">Additional Information</h5>

@foreach($fields as $field)

<div class="col-md-6 mb-3">

<label class="form-label">{{ $field->field_name }}</label>

@if($field->field_type == 'text')

<input type="text" name="fields[{{ $field->id }}]" class="form-control">

@elseif($field->field_type == 'number')

<input type="number" name="fields[{{ $field->id }}]" class="form-control">

@elseif($field->field_type == 'date')

<input type="date" name="fields[{{ $field->id }}]" class="form-control">

@elseif($field->field_type == 'checkbox')

<div class="form-check">
<input type="checkbox" name="fields[{{ $field->id }}]" value="Yes" class="form-check-input">
</div>

@elseif($field->field_type == 'dropdown')

<select name="fields[{{ $field->id }}]" class="form-control">

<option value="">Select {{ $field->field_name }}</option>

@foreach($field->options as $option)

<option value="{{ $option->option_value }}">
{{ $option->option_value }}
</option>

@endforeach

</select>

@endif

</div>

@endforeach
<!-- Upload Section -->
<h5 class="mt-4 mb-3 text-primary">Upload Files</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Photo</label>
<input type="file" name="photo" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Document</label>
<input type="file" name="document" class="form-control">
</div>

</div>

<div class="text-end mt-4">
<button type="submit" class="btn btn-success px-4">
Save Student
</button>
</div>

</form>

</div>

</div>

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

</script>

@endsection