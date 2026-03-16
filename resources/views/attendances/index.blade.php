@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
<h3 class="fw-bold">Attendance List</h3>

<a href="{{ route('attendances.create') }}" class="btn btn-primary">
+ Add Attendance
</a>
</div>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Student Name</th>
<th>Date</th>
<th>Status</th>
<th width="200">Action</th>
</tr>

</thead>

<tbody>

@foreach($attendances as $attendance)

<tr>

<td>{{ $attendance->id }}</td>
<td>{{ optional($attendance->student)->name }}</td>
<td>{{ $attendance->date }}</td>

<td>
@if($attendance->status == 'Present')
<span class="badge bg-success">Present</span>
@else
<span class="badge bg-danger">Absent</span>
@endif
</td>

<td>

<a href="{{ route('attendances.edit',$attendance->id) }}"
class="btn btn-sm btn-warning">
Edit
</a>

<form action="{{ route('attendances.destroy',$attendance->id) }}"
method="POST"
style="display:inline-block">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this attendance record?')">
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