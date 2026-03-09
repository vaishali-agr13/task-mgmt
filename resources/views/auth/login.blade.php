<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login</title>

<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">

</head>

<body class="hold-transition login-page">
@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif
<div class="login-box">

<div class="login-logo">
Login
</div>

<div class="card">

<div class="card-body login-card-body">

<p class="login-box-msg">Sign in to start your session</p>

<form method="POST" action="{{ route('login') }}">
@csrf

<div class="input-group mb-3">

<input type="email" name="email" class="form-control" placeholder="Email">

<div class="input-group-append">
<div class="input-group-text">
<span class="fas fa-envelope"></span>
</div>
</div>

</div>

<div class="input-group mb-3">

<input type="password" name="password" class="form-control" placeholder="Password">

<div class="input-group-append">
<div class="input-group-text">
<span class="fas fa-lock"></span>
</div>
</div>

</div>

<div class="row">

<div class="col-8">
<div class="icheck-primary">
<input type="checkbox" id="remember">
<label for="remember">Remember Me</label>
</div>
</div>

<div class="col-4">
<button type="submit" class="btn btn-primary btn-block">Sign In</button>
</div>

</div>

</form>

</div>

</div>

</div>

<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>

</body>
</html>