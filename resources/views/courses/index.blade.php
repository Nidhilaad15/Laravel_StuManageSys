@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">
<h3 class="fw-bold">Courses</h3>

<a href="{{ route('courses.create') }}" class="btn btn-success">
+ Add Course
</a>
</div>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-striped table-hover">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Name</th>
<th>Code</th>
<th>Duration</th>
<th width="200">Action</th>
</tr>
</thead>

<tbody>

@foreach($courses as $course)

<tr>

<td>{{ $course->id }}</td>
<td>{{ $course->course_name }}</td>
<td>{{ $course->course_code }}</td>
<td>{{ $course->duration }}</td>

<td>

<a href="{{ route('courses.edit',$course->id) }}" 
class="btn btn-sm btn-warning">
Edit
</a>

<form action="{{ route('courses.destroy',$course->id) }}" 
method="POST" 
style="display:inline-block">

@csrf
@method('DELETE')

<button type="submit" 
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this course?')">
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