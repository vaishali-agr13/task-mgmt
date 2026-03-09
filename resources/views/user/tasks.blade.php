

@extends('layouts.app')

@section('content')




<section class="content">

<div class="container-fluid">

<h5>My Tasks</h5>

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

<tbody>

@foreach($tasks as $task)



<tr>

<td>{{ $task->id }}</td>

<td>{{ $task->project->name }}</td>

<td>{{ $task->title }}</td>

<td>{{ $task->user->name }}</td>

<td>

<span class="status-badge {{ strtolower($task->status) }}">
                    {{ ucfirst($task->status) }}
</span>

</td>

<td>



<form method="POST" action="/task/status/{{ $task->id }}">
@csrf

<select name="status">
<option value="pending">Pending</option>
<option value="in_progress">In Progress</option>
<option value="done">Done</option>
</select>

<button type="submit">Update</button>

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