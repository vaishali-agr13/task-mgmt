@extends('layouts.auth')

@section('content')

<div class="register-box">

<div class="register-logo">
<b>Register</b>
</div>

<div class="card">

<div class="card-body register-card-body">

<p class="login-box-msg">Register a new membership</p>

<form method="POST" action="{{ route('register') }}">
@csrf

<div class="input-group mb-3">
<input type="text" name="name" class="form-control" placeholder="Full name">
</div>

<div class="input-group mb-3">
<input type="email" name="email" class="form-control" placeholder="Email">
</div>

<div class="input-group mb-3">
<input type="password" name="password" class="form-control" placeholder="Password">
</div>

<div class="input-group mb-3">
<input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password">
</div>

<button type="submit" class="btn btn-primary btn-block">Register</button>

</form>

</div>

</div>

</div>

@endsection