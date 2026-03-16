@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-warning">
<h4 class="mb-0">Edit Exam</h4>
</div>

<div class="card-body">

<form action="{{ route('exams.update',$exam->id) }}" method="POST">

@csrf
@method('PUT')

<div class="row">

<h5 class="mb-3 text-warning">Exam Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Exam Name</label>
<input type="text" name="exam_name" class="form-control"
value="{{ $exam->exam_name }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Select Course</label>

<select name="course_id" class="form-control">

@foreach($courses as $course)

<option value="{{ $course->id }}"
{{ $exam->course_id == $course->id ? 'selected' : '' }}>

{{ $course->course_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-6 mb-3">
<label class="form-label">Exam Date</label>

<input type="date" name="exam_date" class="form-control"
value="{{ $exam->exam_date }}">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Total Marks</label>

<input type="number" name="total_marks" class="form-control"
value="{{ $exam->total_marks }}">
</div>

</div>

<div class="text-end mt-4">

<button type="submit" class="btn btn-warning px-4">
Update Exam
</button>

</div>

</form>

</div>

</div>

</div>

@endsection