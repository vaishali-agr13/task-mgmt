<h2>Notifications</h2>

@foreach($notifications as $notification)

<p>
{{ $notification->data['message'] }}
</p>

<hr>

@endforeach