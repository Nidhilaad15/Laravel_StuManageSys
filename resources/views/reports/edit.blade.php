@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-warning">
<h4 class="mb-0">Edit Student Report</h4>
</div>

<div class="card-body">

<form action="{{ route('reports.update',$report->id) }}" method="POST">

@csrf
@method('PUT')

<div class="row">

<h5 class="mb-3 text-warning">Report Information</h5>

<div class="col-md-6 mb-3">

<label class="form-label">Select Student</label>

<select name="student_id" class="form-control">

@foreach($students as $student)

<option value="{{ $student->id }}"
{{ $report->student_id == $student->id ? 'selected' : '' }}>

{{ $student->name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Select Exam</label>

<select name="exam_id" class="form-control">

@foreach($exams as $exam)

<option value="{{ $exam->id }}"
{{ $report->exam_id == $exam->id ? 'selected' : '' }}>

{{ $exam->exam_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Marks Obtained</label>

<input type="number" name="marks_obtained" class="form-control"
value="{{ $report->marks_obtained }}">

</div>

</div>

<div class="text-end mt-4">

<button type="submit" class="btn btn-warning px-4">
Update Report
</button>

</div>

</form>

</div>

</div>

</div>

@endsection