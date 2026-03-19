@extends('layouts.app')

@section('content')

<div class="container">

<h3>Questions for {{ $exam->exam_name }}</h3>

{{-- ✅ SHOW ONLY FOR ADMIN --}}
@if(trim(strtolower(Auth::user()->role)) == 'admin')
<a href="{{ route('questions.create',$exam->id) }}" class="btn btn-primary mb-3">
    Add Question
</a>
@endif

<table class="table table-bordered">

<tr>
<th>#</th>
<th>Question</th>
<th>Options</th>

{{-- ✅ ADD ACTION COLUMN --}}
@if(trim(strtolower(Auth::user()->role)) == 'admin')
<th>Action</th>
@endif

</tr>

@foreach($questions as $q)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $q->question }}</td>

<td>

@foreach($q->options as $option)

<div>
{{ $option->option_text }}

{{-- Show correct answer only to admin --}}
@if(trim(strtolower(Auth::user()->role)) == 'admin' && $option->is_correct)
    <strong class="text-success">(Correct)</strong>
@endif

</div>

@endforeach

</td>

{{-- ✅ ACTION BUTTONS --}}
@if(trim(strtolower(Auth::user()->role)) == 'admin')
<td>

    {{-- EDIT --}}
    <a href="{{ route('questions.edit', $q->id) }}" class="btn btn-sm btn-warning">
        Edit
    </a>

    {{-- DELETE --}}
    <form action="{{ route('questions.delete', $q->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')

        <button class="btn btn-sm btn-danger"
            onclick="return confirm('Are you sure you want to delete this question?')">
            Delete
        </button>
    </form>

</td>
@endif

</tr>

@endforeach

</table>

</div>

@endsection