@extends('layouts.app')

@section('content')

<h3 class="page-title">Admin Dashboard</h3>

<div class="row g-4 mt-2">

<div class="col-md-3">
<div class="card text-white bg-success shadow-sm">
<div class="card-body">
<h6 class="card-title">Total Students</h6>
<h3>{{ $totalStudents }}</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-warning shadow-sm">
<div class="card-body">
<h6 class="card-title">Total Courses</h6>
<h3>{{ $totalCourses }}</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-dark bg-info shadow-sm">
<div class="card-body">
<h6 class="card-title">Total Teachers</h6>
<h3>{{ $totalTeachers }}</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-primary shadow-sm">
<div class="card-body">
<h6 class="card-title">Attendance Today</h6>
<h3>{{ $totalAttendance }}</h3>
</div>
</div>
</div>

</div>


<div class="card mt-5 shadow-sm">

<div class="card-header bg-white fw-bold">
Student List
</div>

<div class="card-body p-0">

<table class="table table-hover mb-0">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Course</th>
<th>Status</th>
</tr>
</thead>

<tbody>

@foreach($students as $student)

<tr>
<td>{{ $student->id }}</td>
<td>{{ $student->name }}</td>
<td>{{ $student->course->course_name ?? '' }}</td>
<td>
<span class="badge bg-success">Active</span>
</td>
</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endsection