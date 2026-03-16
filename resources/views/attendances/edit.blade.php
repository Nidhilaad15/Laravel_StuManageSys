@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-warning">
<h4 class="mb-0">Edit Attendance</h4>
</div>

<div class="card-body">

<form action="{{ route('attendances.update',$attendance->id) }}" method="POST">

@csrf
@method('PUT')

<div class="row">

<h5 class="mb-3 text-warning">Attendance Information</h5>

<div class="col-md-6 mb-3">

<label class="form-label">Select Student</label>

<select name="student_id" class="form-control">

@foreach($students as $student)

<option value="{{ $student->id }}"
@if($attendance->student_id == $student->id) selected @endif>

{{ $student->name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Date</label>

<input type="date" name="date" class="form-control"
value="{{ $attendance->date }}">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Status</label>

<select name="status" class="form-control">

<option value="Present"
{{ $attendance->status == 'Present' ? 'selected' : '' }}>
Present
</option>

<option value="Absent"
{{ $attendance->status == 'Absent' ? 'selected' : '' }}>
Absent
</option>

</select>

</div>

</div>

<div class="text-end mt-4">

<button type="submit" class="btn btn-warning px-4">
Update Attendance
</button>

</div>

</form>

</div>

</div>

</div>

@endsection