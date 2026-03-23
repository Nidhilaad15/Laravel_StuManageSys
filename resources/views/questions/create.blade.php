@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4 class="mb-0">Add Question for {{ $exam->exam_name }}</h4>
</div>

<div class="card-body">

<form action="{{ route('questions.store') }}" method="POST">

@csrf

<input type="hidden" name="exam_id" value="{{ $exam->id }}">

{{-- ✅ SHOW ERROR IF NO CORRECT ANSWER SELECTED --}}
@if($errors->has('correct'))
<div class="alert alert-danger">
    {{ $errors->first('correct') }}
</div>
@endif

<div class="mb-3">
<label class="form-label">Question</label>
<textarea name="question" class="form-control" rows="3" placeholder="Enter question"></textarea>
</div>

<hr>

<h5>Options</h5>

<div id="options">

<div class="row mb-2 option-row">

<div class="col-md-1 text-center">
<input type="radio" name="correct" value="0">
</div>

<div class="col-md-11">
<input type="text" name="options[]" class="form-control" placeholder="Enter option">
</div>

</div>


<div class="row mb-2 option-row">

<div class="col-md-1 text-center">
<input type="radio" name="correct" value="1">
</div>

<div class="col-md-11">
<input type="text" name="options[]" class="form-control" placeholder="Enter option">
</div>

</div>

</div>

<div class="mt-3">

<button type="button" onclick="addOption()" class="btn btn-secondary">
+ Add Option
</button>

<button type="submit" class="btn btn-success">
Save Question
</button>

</div>

</form>

</div>
</div>
</div>


<script>

let optionIndex = 2;

function addOption()
{

let div = document.createElement("div");

div.classList.add("row","mb-2","option-row");

div.innerHTML = `
<div class="col-md-1 text-center">
<input type="radio" name="correct" value="${optionIndex}">
</div>

<div class="col-md-11">
<input type="text" name="options[]" class="form-control" placeholder="Enter option">
</div>
`;

document.getElementById("options").appendChild(div);

optionIndex++;

}

</script>

@endsection