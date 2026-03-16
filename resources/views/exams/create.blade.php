@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-secondary text-white">
<h4 class="mb-0">Add New Exam</h4>
</div>

<div class="card-body">

<form action="{{ route('exams.store') }}" method="POST">

@csrf

<div class="row">

<h5 class="mb-3 text-secondary">Exam Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Exam Name</label>
<input type="text" name="exam_name" class="form-control" placeholder="Enter exam name">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Select Course</label>
<select name="course_id" class="form-control">

<option value="">-- Select Course --</option>

@foreach($courses as $course)
<option value="{{ $course->id }}">
{{ $course->course_name }}
</option>
@endforeach

</select>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Exam Date</label>
<input type="date" name="exam_date" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Total Marks</label>
<input type="number" name="total_marks" class="form-control" placeholder="Enter total marks">
</div>

</div>

<div class="text-end mt-4">
<button type="submit" class="btn btn-secondary px-4">
Save Exam
</button>
</div>

</form>

</div>

</div>

</div>

@endsection