@extends('layouts.app')

@section('content')

<section class="content">
<div class="container-fluid">

<h3>Create Project</h3>

<div class="card card-primary">

<div class="card-header">
 <h3 class="card-title">{{ $project->exists ? 'Edit Project' : 'Create Project' }}</h3>

</div>
<form action="{{ $project->exists ? route('projects.update', $project->id) : route('projects.store') }}" method="POST">

<!-- <form method="POST" action="/admin/projects"> -->
   @csrf

    @if($project->exists)
            @method('PUT')
    @endif

<div class="card-body">

<div class="form-group">
    <label>Project Name</label>


    <input type="text" name="name" id="name" class="form-control"  placeholder="Enter project name"  value="{{ old('name', $project->name) }}" required>
            @error('name')
                    <div class="text-danger">{{ $message }}</div>
            @enderror

</div>

<div class="form-group">
   <label>Description</label> 
   <textarea name="description" id="description" class="form-control">{{ old('description', $project->description) }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
</div>

</div>

<div class="card-footer">

<button type="submit" class="btn btn-primary">
Submit
</button>

</div>

</form>

</div>

</div>
</section>

@endsection