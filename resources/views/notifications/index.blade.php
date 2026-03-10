@extends('layouts.app')

@section('content')

<section class="content">
<div class="container-fluid">

<h5>Manage Notification</h5>

<div class="card">
<div class="card-header">
<h3 class="card-title">Notification List</h3>



</div>

<div class="card-body p-0">
    @if($notifications->count() > 0)

<table class="table table-striped">

<thead>
<tr>

<th>Task Title</th>
<th>Description</th>
<th>Status</th>
<th>By</th>
<th>Created at</th>
</tr>
</thead>

<tbody>
    @foreach($notifications as $notification)
        <tr>
            
            <td>{{ $notification->data['task_title'] }}</td>
            <td>{{ $notification->data['message']}}</td>
            <td>{{ $notification->data['status']}}</td>
            <td>{{ $notification->data['updated_by']}}</td>
            <td> {{ $notification->created_at->format('Y-m-d')}}</td>
        </tr>





@endforeach


</tbody>

</table>
@else
        <!-- Empty list message -->
              <p style="text-align: center; color: #555; margin-top: 20px;">No Notification.</p>

    @endif

</div>

</div>

</div>
</section>

@endsection
