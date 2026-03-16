
@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between mb-3">

<h3>Student Fields</h3>

<a href="{{ route('student-fields.create') }}" class="btn btn-success">
Add Field
</a>

</div>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Field Name</th>
<th>Type</th>
<th>Required</th>
<th>Active</th>
<th>Action</th>
</tr>

@foreach($fields as $field)

<tr>
<td>{{ $field->id }}</td>
<td>{{ $field->field_name }}</td>
<td>{{ $field->field_type }}</td>
<td>{{ $field->required ? 'Yes':'No' }}</td>
<td>{{ $field->active ? 'Yes':'No' }}</td>

<td>

<a href="{{ route('student-fields.edit',$field->id) }}"
class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('student-fields.destroy',$field->id) }}"
method="POST"
style="display:inline-block">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm"
onclick="return confirm('Delete this field?')">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</table>

</div>

@endsection