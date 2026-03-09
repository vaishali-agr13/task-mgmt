<h1>User Dashboard</h1>




<!-- <h1>Admin Dashboard</h1>

<a href="/admin/projects">Manage Projects</a> |
<a href="/admin/tasks">Manage Tasks</a> |
<a href="/logout">Logout</a> -->


@extends('layouts.app')

@section('content')

<section class="content">

<div class="container-fluid">

<h3>User Dashboard</h3>

<div class="row">

<div class="col-lg-3 col-6">

<div class="card">

<div class="card-body">

<h3>10</h3>
<p>Total Projects</p>

</div>

</div>

</div>

<div class="col-lg-3 col-6">

<div class="card">

<div class="card-body">

<h3>25</h3>
<p>Total Tasks</p>

</div>

</div>

</div>

</div>

</div>

</section>

@endsection