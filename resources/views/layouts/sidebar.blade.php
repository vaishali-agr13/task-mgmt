<aside class="main-sidebar sidebar-dark-primary elevation-4">



<div class="sidebar">

<div class="user-panel mt-3 pb-3 mb-3 d-flex">
<div class="image">
<!-- <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image"> -->
</div>
<div class="info">
<a href="#" class="d-block">{{ auth()->user()->name }}</a>
</div>
</div>



<nav class="mt-2">


<ul class="nav nav-pills nav-sidebar flex-column">

 @if(auth()->user()->role == 'admin')
<li class="nav-item">
<a href="{{ route('admin.dashboard') }}" class="nav-link">
<i class="nav-icon fas fa-tachometer-alt"></i>
<p>Dashboard</p>
</a>
</li>

<li class="nav-item">
<a href="{{ route('projects.index') }}" class="nav-link">
<p>Manage Projects</p>
</a>
</li>
<li class="nav-item">
<a href="{{ route('tasks.index') }}" class="nav-link">
<p>Manage Tasks</p>
</a>
</li>

<li class="nav-item">
<a href="{{ route('tasks.create') }}" class="nav-link">
<p>Assign Task</p>
</a>
</li>

<li class="nav-item">



@if(auth()->user()->role == 'admin')
    <a href="{{ route('admin.notifications') }}" class="nav-link">
        Notifications
    </a>
@else
    <a href="{{ route('user.notifications') }}" class="nav-link">
        Notifications
    </a>
@endif
</li>
{{-- User links --}}
                    @elseif(auth()->user()->role == 'user')
                        <li class="nav-item">
                            <a href="{{ route('user.tasks')  }}" class="nav-link">
                                <p>My Task</p>
                            </a>
                        </li>

              
                    @endif
                    

</ul>
</nav>

</div>

</aside>