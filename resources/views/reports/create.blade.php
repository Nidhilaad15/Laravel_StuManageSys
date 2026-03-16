@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-dark text-white">
<h4 class="mb-0">Add Student Report</h4>
</div>

<div class="card-body">

<form action="{{ route('reports.store') }}" method="POST">

@csrf

<div class="row">

<h5 class="mb-3 text-dark">Report Information</h5>

<div class="col-md-6 mb-3">
<label class="form-label">Select Student</label>

<select name="student_id" class="form-control">

<option value="">-- Select Student --</option>

@foreach($students as $student)
<option value="{{ $student->id }}">
{{ $student->name }}
</option>
@endforeach

</select>

</div>

<div class="col-md-6 mb-3">
<label class="form-label">Select Exam</label>

<select name="exam_id" class="form-control">

<option value="">-- Select Exam --</option>

@foreach($exams as $exam)
<option value="{{ $exam->id }}">
{{ $exam->exam_name }}
</option>
@endforeach

</select>

</div>

<div class="col-md-6 mb-3">
<label class="form-label">Marks Obtained</label>

<input type="number" name="marks_obtained" class="form-control"
placeholder="Enter marks obtained">

</div>

</div>

<div class="text-end mt-4">

<button type="submit" class="btn btn-dark px-4">
Save Report
</button>

</div>

</form>

</div>

</div>

</div>

@endsection