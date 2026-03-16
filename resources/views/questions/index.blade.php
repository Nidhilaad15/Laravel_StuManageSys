@extends('layouts.app')

@section('content')

<div class="container">

<h3>Questions for {{ $exam->exam_name }}</h3>

<a href="{{ route('questions.create',$exam->id) }}" class="btn btn-primary mb-3">
Add Question
</a>

<table class="table table-bordered">

<tr>
<th>#</th>
<th>Question</th>
<th>Options</th>
</tr>

@foreach($questions as $q)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $q->question }}</td>

<td>

@foreach($q->options as $option)

<div>
{{ $option->option_text }}
</div>

@endforeach

</td>

</tr>

@endforeach

</table>

</div>

@endsection