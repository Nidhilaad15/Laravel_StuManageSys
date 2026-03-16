@php
$phones = explode(',', $teacher->phone);
@endphp 

@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

 <div class="bg-warning text-white p-2">
<h4 class="mb-0">Edit Teacher</h4>
</div>
<!-- <div class="edit-header">
<h4 class="mb-0">Edit Teacher</h4>
</div> -->

<div class="card-body">

<form action="{{ route('teachers.update',$teacher->id) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="row">

<div class="col-md-6 mb-3">
<label>First Name</label>
<input type="text" name="name" class="form-control" value="{{ $teacher->name }}">
</div>

<div class="col-md-6 mb-3">
<label>Last Name</label>
<input type="text" name="last_name" class="form-control" value="{{ $teacher->last_name }}">
</div>

<div class="col-md-6 mb-3">
<label>Date of Birth</label>
<input type="date" name="dob" class="form-control" value="{{ $teacher->dob }}">
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="{{ $teacher->email }}">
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
<label>Subject</label>
<input type="text" name="subject" class="form-control" value="{{ $teacher->subject }}">
</div>

<div class="col-md-6 mb-3">
<label>Qualification</label>
<input type="text" name="qualification" class="form-control" value="{{ $teacher->qualification }}">
</div>

<div class="col-md-6 mb-3">
<label>Experience</label>
<input type="text" name="experience" class="form-control" value="{{ $teacher->experience }}">
</div>

<div class="col-12 mb-3">
<label>Address</label>
<textarea name="address" class="form-control">{{ $teacher->address }}</textarea>
</div>

<div class="col-md-6 mb-3">
<label>Photo</label>
<input type="file" name="photo" class="form-control">

@if($teacher->photo)
<img src="{{ asset('uploads/photos/'.$teacher->photo) }}" width="100" class="mt-2">
@endif

</div>

<div class="col-md-6 mb-3">
<label>Resume</label>
<input type="file" name="document" class="form-control">

@if($teacher->document)
<a href="{{ asset('uploads/documents/'.$teacher->document) }}" target="_blank">
View Current Document
</a>
@endif

</div>

</div>

<div class="text-end">

<button type="submit" class="btn btn-warning">
Update Teacher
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