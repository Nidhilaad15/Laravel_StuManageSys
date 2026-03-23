@extends('layouts.app')

@section('content')

<div class="container">

<h3>Questions for {{ $exam->exam_name }}</h3>

{{-- ================= ADMIN VIEW ================= --}}
@if(trim(strtolower(Auth::user()->role)) == 'admin')

<a href="{{ route('questions.create',$exam->id) }}" class="btn btn-primary mb-3">
    Add Question
</a>

<table class="table table-bordered">

<tr>
<th>#</th>
<th>Question</th>
<th>Options</th>
<th>Action</th>
</tr>

@foreach($questions as $q)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $q->question }}</td>

<td>
@foreach($q->options as $option)
<div>
{{ $option->option_text }}

@if($option->is_correct)
<strong class="text-success">(Correct)</strong>
@endif

</div>
@endforeach
</td>

<td>
<a href="{{ route('questions.edit', $q->id) }}" class="btn btn-sm btn-warning">
    Edit
</a>

<form action="{{ route('questions.delete', $q->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger"
        onclick="return confirm('Are you sure?')">
        Delete
    </button>
</form>
</td>

</tr>

@endforeach

</table>

{{-- ================= STUDENT VIEW ================= --}}
@else

<form action="{{ route('exam.submit') }}" method="POST">

@csrf
<input type="hidden" name="exam_id" value="{{ $exam->id }}">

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
    <input type="radio"
           name="answers[{{ $q->id }}]"
           value="{{ $option->id }}">

    {{ $option->option_text }}
</div>

@endforeach

</td>

</tr>

@endforeach

</table>

<button type="submit" class="btn btn-success mt-3">
    Submit Exam
</button>

</form>

@endif

</div>

@endsection