@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow-lg">

<div class="card-header bg-info text-white">
<h4 class="mb-0">Add Attendance</h4>
</div>

<div class="card-body">

<form action="{{ route('attendances.store') }}" method="POST">

@csrf

<div class="row">

<h5 class="mb-3 text-info">Attendance Information</h5>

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
<label class="form-label">Date</label>
<input type="date" name="date" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Status</label>

<select name="status" class="form-control">
<option value="">-- Select Status --</option>
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>

</div>

</div>

<div class="text-end mt-4">
<button type="submit" class="btn btn-info px-4">
Save Attendance
</button>
</div>

</form>

</div>

</div>

</div>

@endsection