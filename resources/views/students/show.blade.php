
@extends('layouts.app')

@section('content')

<div class="container">

<h3 class="mb-4">Student Details</h3>

<div class="card shadow">

<div class="card-body">

<div class="row">

<div class="col-md-4 text-center">

@if($student->photo)
<img src="{{ asset('uploads/photos/'.$student->photo) }}" 
width="150"
style="border-radius:10px;">
@endif

</div>

<div class="col-md-8">

<p><strong>Name:</strong> {{ $student->name }} {{ $student->last_name }}</p>

<p><strong>Date of Birth:</strong> {{ $student->dob }}</p>

<p><strong>Email:</strong> {{ $student->email }}</p>

<p><strong>Phone:</strong> {{ $student->phone }}</p>

<p><strong>Course:</strong> {{ $student->course->course_name ?? '' }}</p>

<p><strong>Mother Name:</strong> {{ $student->mother_name }}</p>

<p><strong>Father Name:</strong> {{ $student->father_name }}</p>

<p><strong>Mother Occupation:</strong> {{ $student->mother_occu }}</p>

<p><strong>Father Occupation:</strong> {{ $student->father_occu }}</p>

<p><strong>Address:</strong> {{ $student->address }}</p>

@if($student->document)
<p>
<strong>Document:</strong>
<a href="{{ asset('uploads/documents/'.$student->document) }}" target="_blank">
View Document
</a>
</p>
@endif

</div>

</div>

</div>

</div>

</div>

@endsection