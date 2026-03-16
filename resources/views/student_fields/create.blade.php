
@extends('layouts.app')

@section('content')

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4 class="mb-0">Add Student Custom Field</h4>
</div>

<div class="card-body">

<form action="{{ route('student-fields.store') }}" method="POST">

@csrf

<div class="mb-3">
<label class="form-label">Field Name</label>
<input type="text" name="field_name" class="form-control" placeholder="Enter Field Name">
</div>

<div class="mb-3">
<label class="form-label">Field Type</label>
<select name="field_type" class="form-select">
<option value="">Select Type</option>
<option value="text">Text</option>
<option value="number">Number</option>
<option value="dropdown">Dropdown</option>
<option value="date">Date</option>
<option value="checkbox">Checkbox</option>
<option value="file">File Upload</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Dropdown Options</label>
<input type="text" name="options" class="form-control" placeholder="Example: A+,B+,O+,AB+">
<small class="text-muted">Only for dropdown fields (comma separated)</small>
</div>

<div class="row">

<div class="col-md-6">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="required" value="1">
<label class="form-check-label">Required Field</label>
</div>
</div>

<div class="col-md-6">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="active" value="1" checked>
<label class="form-check-label">Active Field</label>
</div>
</div>

</div>

<div class="mt-3">
<label class="form-label">Display Order</label>
<input type="number" name="field_order" class="form-control" placeholder="1,2,3...">
</div>

<div class="mt-4">
<button type="submit" class="btn btn-success">
Save Field
</button>

<a href="{{ route('student-fields.index') }}" class="btn btn-secondary">
Back
</a>
</div>

</form>

</div>
</div>
</div>

@endsection