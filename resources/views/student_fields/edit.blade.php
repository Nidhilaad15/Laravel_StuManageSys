
@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header bg-warning text-white">
<h4>Edit Student Field</h4>
</div>

<div class="card-body">

<form action="{{ route('student-fields.update',$field->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Field Name</label>
<input type="text" name="field_name" class="form-control"
value="{{ $field->field_name }}">
</div>

<div class="mb-3">
<label>Field Type</label>

<select name="field_type" class="form-control">

<option value="text" {{ $field->field_type=='text'?'selected':'' }}>Text</option>

<option value="number" {{ $field->field_type=='number'?'selected':'' }}>Number</option>

<option value="dropdown" {{ $field->field_type=='dropdown'?'selected':'' }}>Dropdown</option>

<option value="date" {{ $field->field_type=='date'?'selected':'' }}>Date</option>

<option value="checkbox" {{ $field->field_type=='checkbox'?'selected':'' }}>Checkbox</option>

</select>
</div>

<div class="mb-3">
<label>Required</label>

<select name="required" class="form-control">

<option value="1" {{ $field->required?'selected':'' }}>Yes</option>
<option value="0" {{ !$field->required?'selected':'' }}>No</option>

</select>

</div>

<div class="mb-3">
<label>Active</label>

<select name="active" class="form-control">

<option value="1" {{ $field->active?'selected':'' }}>Yes</option>
<option value="0" {{ !$field->active?'selected':'' }}>No</option>

</select>

</div>

<div class="mb-3">
<label>Display Order</label>
<input type="number" name="field_order"
class="form-control"
value="{{ $field->field_order }}">
</div>

<button class="btn btn-success">
Update Field
</button>

<a href="{{ route('student-fields.index') }}"
class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</div>

@endsection