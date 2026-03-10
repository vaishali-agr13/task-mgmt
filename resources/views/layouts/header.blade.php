@php
   $notifications = auth()->user()->unreadNotifications;
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
</li>
<li class="nav-item d-none d-sm-inline-block">
<a href="#" class="nav-link">Home</a>
</li>
<li class="nav-item d-none d-sm-inline-block">
<a href="#" class="nav-link">Contact</a>
</li>
</ul>

<ul class="navbar-nav ml-auto">




<li class="nav-item dropdown">
<a class="nav-link" data-toggle="dropdown" href="#">
<i class="far fa-bell"></i>
<span class="badge badge-warning navbar-badge">{{ $notifications->count() }}</span>
</a>









<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">



@foreach($notifications  as $notification)
            
      

<div class="dropdown-divider"></div>
<a href="#" class="dropdown-item">

<div class="media">
<!-- <img src="dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3"> -->
<div class="media-body">
<h3 class="dropdown-item-title">
@if(isset($notification->data['user_name']))
    {{ $notification->data['user_name'] }}
@endif
<span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
</h3>
<p class="text-sm">{{ $notification->data['task_name'] }}</p>
<p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> {{ $notification->created_at->diffForHumans() }}</p>
</div>
</div>

</a>
  @endforeach









<div class="dropdown-divider"></div>

@if(auth()->user()->role == 'admin')
    <a href="{{ route('admin.notifications') }}" class="dropdown-item dropdown-footer">
        See All Notifications
    </a>
@else
    <a href="{{ route('user.notifications') }}" class="dropdown-item dropdown-footer">
        See All Notifications
    </a>
@endif


</div>
</li>
<li class="nav-item">
<a class="nav-link" data-widget="fullscreen" href="#" role="button">
<i class="fas fa-expand-arrows-alt"></i>
</a>
</li>
<li class="nav-item">
<a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
<i class="fas fa-th-large"></i>
</a>
</li>

<li class="nav-item">
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>
</li>
</ul>
</nav>