@extends('layouts.app')

@section('content')

<section class="content">
<div class="container-fluid">

<h5>Manage Projects</h5>

<div class="card">
<div class="card-header">
<h3 class="card-title">Projects List</h3>

<div class="card-tools">
<a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">
Add Project
</a>
</div>

</div>

<div class="card-body p-0">
    @if($projects->count() > 0)

<table class="table table-striped">

<thead>
<tr>
<th>ID</th>
<th>Project Name</th>
<th>Description</th>
<th>Action</th>
</tr>
</thead>

    @if(session('success'))
        <div class="alert alert-success" id="success-msg">{{ session('success') }}</div>
    @endif

<tbody>
@foreach($projects as $project)
<tr>
<td>{{ $project->id }}</td>
<td>{{ $project->name }}</td>
<td>{{ $project->description }}</td>
<td>


        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-primary btn-sm">Edit</a>
        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Are you sure?')">Delete</button>
        </form>


</td>
</tr>





@endforeach


</tbody>

</table>
@else
        <!-- Empty list message -->
              <p style="text-align: center; color: #555; margin-top: 20px;">No Project found.</p>

    @endif

</div>

</div>

</div>
</section>

@endsection

<script>
        // Hide after 2 seconds (2000 milliseconds)
        setTimeout(function() {
            let msg = document.getElementById('success-msg');
            if(msg){
                msg.style.display = 'none';
            }
        }, 2000);
    </script>