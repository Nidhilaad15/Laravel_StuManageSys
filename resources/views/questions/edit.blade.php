@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Question</h3>

<form action="{{ route('questions.update', $question->id) }}" method="POST">

@csrf

{{-- QUESTION --}}
<label>Question</label>
<textarea name="question" class="form-control mb-3">{{ $question->question }}</textarea>

{{-- OPTIONS --}}
<label>Options</label>

@foreach($question->options as $option)

<div class="mb-2">

    {{-- Radio button for correct answer --}}
    <input type="radio" name="correct" value="{{ $option->id }}"
        {{ $option->is_correct ? 'checked' : '' }}>

    {{-- Option input --}}
    <input type="text"
           name="options[{{ $option->id }}]"
           value="{{ $option->option_text }}"
           class="form-control d-inline w-75">

</div>

@endforeach

<br>

<button type="submit" class="btn btn-success">Update</button>

</form>

</div>

@endsection