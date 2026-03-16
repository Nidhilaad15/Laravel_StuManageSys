@extends('layouts.app')

@section('content')

<div class="container">

<!-- <div class="card shadow-lg">
    <div class="card-header page-header">
    <h4 class="mb-0">Edit Course</h4>
</div> -->

<div class="card-header bg-success">
<h4 class="mb-0">Edit Course</h4>
</div>

<div class="card-body">

<form action="{{ route('courses.update',$course->id) }}" method="POST">

@csrf
@method('PUT')


<div class="row">

<h5 class="mb-3 text-warning">Course Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Course Name</label>
<input type="text" name="course_name" class="form-control" value="{{ $course->course_name }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Course Code</label>
<input type="text" name="course_code" class="form-control" value="{{ $course->course_code }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Duration</label>
<input type="text" name="duration" class="form-control" value="{{ $course->duration }}">
</div>

</div>

<div class="text-end mt-4">

<button type="submit" class="btn btn-warning px-4">
Update Course
</button>

</div>

</form>

</div>

</div>

</div>

@endsection