@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-success text-white">
<h4 class="mb-0">Add New Teacher</h4>
</div>

<div class="card-body">

<form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">

@csrf

<div class="row">


<h5 class="mb-3 text-success">Personal Information</h5>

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

<div class="phone-field mb-2">

<input type="text" name="phone[]" class="form-control" placeholder="Enter phone number">

<button type="button" onclick="removePhone(this)" class="btn btn-danger btn-sm mt-1">
Remove
</button>

</div>

</div>

<button type="button" onclick="addPhone()" class="btn btn-success mt-2">
Add Phone
</button>
</div>


<h5 class="mt-4 mb-3 text-success">Professional Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Subject</label>
<input type="text" name="subject" class="form-control" placeholder="Enter subject">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Qualification</label>
<input type="text" name="qualification" class="form-control" placeholder="Enter qualification">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Experience</label>
<input type="text" name="experience" class="form-control" placeholder="Years of experience">
</div>


<h5 class="mt-4 mb-3 text-success">Address</h5>

<div class="col-12 mb-3">
<label class="form-label">Address</label>
<textarea name="address" class="form-control" rows="3"></textarea>
</div>


<h5 class="mt-4 mb-3 text-success">Upload Files</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Photo</label>
<input type="file" name="photo" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Resume</label>
<input type="file" name="document" class="form-control">
</div>

</div>

<div class="text-end mt-4">
<button type="submit" class="btn btn-success px-4">
Save Teacher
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

function removePhone(button){
    button.parentElement.remove();
}

</script>

@endsection