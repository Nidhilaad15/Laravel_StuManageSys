
@extends('layouts.app')

@section('content')

<div class="container">

<div class="card shadow">

<div class="card-header bg-info text-white">
<h4>Teacher Details</h4>
</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 text-center">

@if($teacher->photo)
<img src="{{ asset('uploads/photos/'.$teacher->photo) }}" width="150" style="border-radius:10px;">
@endif

</div>

<div class="col-md-8">

<p><strong>Name:</strong> {{ $teacher->name }} {{ $teacher->last_name }}</p>

<p><strong>DOB:</strong> {{ $teacher->dob }}</p>

<p><strong>Email:</strong> {{ $teacher->email }}</p>

<p><strong>Phone:</strong> {{ $teacher->phone }}</p>

<p><strong>Subject:</strong> {{ $teacher->subject }}</p>

<p><strong>Qualification:</strong> {{ $teacher->qualification }}</p>

<p><strong>Experience:</strong> {{ $teacher->experience }}</p>

<p><strong>Address:</strong> {{ $teacher->address }}</p>

@if($teacher->document)
<p>
<strong>Resume:</strong>
<a href="{{ asset('uploads/documents/'.$teacher->document) }}" target="_blank">
View Document
</a>
</p>
@endif

</div>

</div>

</div>

</div>

</div>

@endsection