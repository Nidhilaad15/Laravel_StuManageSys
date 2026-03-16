@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-primary text-white">
<h4 class="mb-0">Add New Course</h4>
</div>

<div class="card-body">

<form action="{{ route('courses.store') }}" method="POST">

@csrf

<div class="row">

<h5 class="mb-3 text-primary">Course Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Course Name</label>
<input type="text" name="course_name" class="form-control" placeholder="Enter course name">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Course Code</label>
<input type="text" name="course_code" class="form-control" placeholder="Enter course code">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Duration</label>
<input type="text" name="duration" class="form-control" placeholder="Enter duration (e.g. 3 Years)">
</div>

</div>

<div class="text-end mt-4">
<button type="submit" class="btn btn-primary px-4">
Save Course
</button>
</div>

</form>

</div>

</div>

</div>

@endsection