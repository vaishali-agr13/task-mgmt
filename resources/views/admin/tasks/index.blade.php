@extends('layouts.app')

@section('content')

<section class="content">

<div class="container-fluid">

<h5>Manage Tasks</h5>

<div class="card">

<div class="card-header">
<h3 class="card-title">Task List</h3>
</div>

<div class="card-body p-0">
    @if($tasks->count() > 0)

<table class="table table-striped">

<thead>

<tr>

<th>ID</th>

<th>Task Title</th>

<th>Project</th>

<th>Assigned User</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

    @if(session('success'))
        <div class="alert alert-success" id="success-msg">{{ session('success') }}</div>
    @endif

<tbody>

@foreach($tasks as $task)


<tr>

<td>{{ $task->id}}</td>

<td>{{ $task->project->name }}</td>

<td>{{ $task->title }}</td>

<td>{{ $task->user->name }}</td>

<td>
<span class="status-badge {{ strtolower($task->status) }}">
                    {{ ucfirst($task->status) }}
</span>
</td>

<td>
<a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-info btn-sm">Edit</a>
<form action="{{ route('tasks.delete', $task->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure to delete this task?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
</form>

</td>

</tr>



@endforeach






</tbody>

</table>
@else
        <!-- Empty list message -->
              <p style="text-align: center; color: #555; margin-top: 20px;">No task found.</p>

    @endif

</div>

</div>

</div>

</section>

@endsection

<style>
.status-badge {
    padding: 5px 10px;
    border-radius: 5px;
    color: #fff;
    font-weight: bold;
}

.status-badge.pending {
    background-color: #f0ad4e; /* Yellow */
}

.status-badge.done {
    background-color: #5cb85c; /* Green */
}

.status-badge.in_progress {
    background-color: #0275d8; /* Blue for example */
}
</style>

<script>
        // Hide after 2 seconds (2000 milliseconds)
        setTimeout(function() {
            let msg = document.getElementById('success-msg');
            if(msg){
                msg.style.display = 'none';
            }
        }, 2000);
    </script>