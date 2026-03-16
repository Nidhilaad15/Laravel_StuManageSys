@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
<h3 class="fw-bold">Students</h3>

<a href="{{ route('students.create') }}" class="btn btn-primary">
+ Add Student
</a>
</div>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-striped table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Phone</th>
<th width="200">Action</th>
</tr>

</thead>

<tbody>

@foreach($students as $student)

<tr>

<td>{{ $student->id }}</td>

<td>
@if($student->photo)
<img src="{{ asset('uploads/photos/'.$student->photo) }}" width="50" height="50" style="border-radius:50%;">
@endif
</td>

<td>{{ $student->name }} {{ $student->last_name }}</td>

<td>{{ $student->email }}</td>

<td>{{ $student->course->course_name ?? '' }}</td>

<td>{{ $student->phone }}</td>

<td>

<a href="{{ route('students.show',$student->id) }}"
class="btn btn-sm btn-info">
View
</a>

<a href="{{ route('students.edit',$student->id) }}"
class="btn btn-sm btn-warning">
Edit
</a>

<form action="{{ route('students.destroy',$student->id) }}"
method="POST"
style="display:inline-block">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this student?')">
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