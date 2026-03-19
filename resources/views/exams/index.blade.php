@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
<h3 class="fw-bold">Exam List</h3>

<a href="{{ route('exams.create') }}" class="btn btn-primary">
+ Add Exam
</a>
</div>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Exam Name</th>
<th>Course</th>
<th>Date</th>
<th>Total Marks</th>
<th width="200">Action</th>
</tr>

</thead>

<tbody>

@foreach($exams as $exam)

<tr>

<td>{{ $exam->id }}</td>
<td>{{ $exam->exam_name }}</td>

<td>
<span class="badge bg-info text-dark">
{{ $exam->course->course_name ?? 'N/A' }}
</span>
</td>

<td>{{ $exam->exam_date }}</td>
<td>{{ $exam->total_marks }}</td>

<td>

<a href="{{ route('questions.index',$exam->id) }}" class="btn btn-sm btn-primary">
    Questions
</a>

<a href="{{ route('exams.edit',$exam->id) }}"
class="btn btn-sm btn-warning">
Edit
</a>

<form action="{{ route('exams.destroy',$exam->id) }}"
method="POST"
style="display:inline-block">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this exam?')">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@endsection