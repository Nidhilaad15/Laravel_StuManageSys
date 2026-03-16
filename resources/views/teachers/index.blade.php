@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3 class="fw-bold">Teachers</h3>

<a href="{{ route('teachers.create') }}" class="btn btn-success">
+ Add Teacher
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
<th>Subject</th>
<th>Phone</th>
<th width="220">Action</th>
</tr>

</thead>

<tbody>

@foreach($teachers as $teacher)

<tr>

<td>{{ $teacher->id }}</td>

<td>
@if($teacher->photo)
<img src="{{ asset('uploads/photos/'.$teacher->photo) }}" width="50" height="50" style="border-radius:50%;">
@endif
</td>

<td>{{ $teacher->name }} {{ $teacher->last_name }}</td>

<td>{{ $teacher->email }}</td>

<td>{{ $teacher->subject }}</td>

<td>{{ $teacher->phone }}</td>

<td>

<a href="{{ route('teachers.show',$teacher->id) }}"
class="btn btn-sm btn-info">
View
</a>

<a href="{{ route('teachers.edit',$teacher->id) }}"
class="btn btn-sm btn-warning">
Edit
</a>

<form action="{{ route('teachers.destroy',$teacher->id) }}"
method="POST"
style="display:inline-block">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this teacher?')">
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