@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
<h3 class="fw-bold">Reports</h3>

<a href="{{ route('reports.create') }}" class="btn btn-primary">
+ Add Report
</a>
</div>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Student</th>
<th>Exam</th>
<th>Marks</th>
<th width="200">Action</th>
</tr>

</thead>

<tbody>

@foreach($reports as $report)

<tr>

<td>{{ $report->id }}</td>

<td>
<span class="badge bg-secondary">
{{ $report->student->name ?? 'N/A' }}
</span>
</td>

<td>
<span class="badge bg-info text-dark">
{{ $report->exam->exam_name ?? 'N/A' }}
</span>
</td>

<td>
<span class="badge bg-success">
{{ $report->marks_obtained }}
</span>
</td>

<td>

<a href="{{ route('reports.edit',$report->id) }}"
class="btn btn-sm btn-warning">
Edit
</a>

<form action="{{ route('reports.destroy',$report->id) }}"
method="POST"
style="display:inline-block">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this report?')">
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