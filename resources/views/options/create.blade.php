
@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Options</h3>

<form action="{{ route('options.store') }}" method="POST">

@csrf

<input type="hidden" name="question_id" value="{{ $question->id }}">

<div class="mb-3">
<label>Option 1</label>
<input type="text" name="options[]" class="form-control">
</div>

<div class="mb-3">
<label>Option 2</label>
<input type="text" name="options[]" class="form-control">
</div>

<div class="mb-3">
<label>Option 3</label>
<input type="text" name="options[]" class="form-control">
</div>

<div class="mb-3">
<label>Option 4</label>
<input type="text" name="options[]" class="form-control">
</div>

<hr>

<h5>Select Correct Answer</h5>

<div>
<input type="radio" name="correct" value="0"> Option 1
</div>

<div>
<input type="radio" name="correct" value="1"> Option 2
</div>

<div>
<input type="radio" name="correct" value="2"> Option 3
</div>

<div>
<input type="radio" name="correct" value="3"> Option 4
</div>

<br>

<button type="submit" class="btn btn-success">
Save Options
</button>

</form>

</div>

@endsection