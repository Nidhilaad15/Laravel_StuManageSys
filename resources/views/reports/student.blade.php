@extends('layouts.app')

@section('content')

<div class="container">

<h3>My Reports</h3>

<table class="table table-bordered">

<tr>
<th>#</th>
<th>Exam</th>
<th>Marks</th>
</tr>

@foreach($reports as $r)

<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $r->exam->exam_name }}</td>
<td>{{ $r->marks_obtained }}</td>
</tr>

@endforeach

</table>

</div>

@endsection