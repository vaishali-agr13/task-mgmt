@extends('layouts.app')

@section('content')

<section class="content">

<div class="container-fluid">

<!-- <h3>Assign Task</h3> -->

<div class="card card-primary">

<div class="card-header">       

<h3>{{ $tasks->id ? 'Edit Task' : 'Assign Task' }}</h3>

</div>



<form action="{{ $tasks->id 
    ? route('tasks.store', $tasks->id)   
    : route('tasks.store')             
}}" method="POST">
@csrf


<div class="card-body">

<div class="form-group">
    <label>Project</label>
    <select name="project_id" class="form-control" required>
        <option value="">Select Project</option>
        @foreach($projects as $project)
            <option value="{{ $project->id }}" 
                @if(old('project_id', $tasks->project_id) == $project->id) selected @endif>
                {{ $project->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Assign User</label>
      <select name="assigned_to" class="form-control" required>
            <option value="">Select User</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ (old('assigned_to', $tasks->assigned_to) == $user->id) ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
       </select>
</div>

<div class="form-group">
<label>Task Title</label>

   <input type="text" name="title" class="form-control" value="{{ old('title', $tasks->title) }}" required>

</div>

<div class="form-group">
<label>Description</label>
   <textarea name="description" class="form-control">{{ old('description', $tasks->description) }}</textarea>

</div>

<div class="form-group">
<label>Status</label>




<select name="status" class="form-control" required>
                @foreach(['pending','in_progress','done'] as $status)
                    <option value="{{ $status }}" {{ (old('status', $tasks->status) == $status) ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>



</div>

</div>

<div class="card-footer">
<button type="submit" class="btn btn-primary">Assign Task</button>
</div>

</form>

</div>

</div>

</section>

@endsection