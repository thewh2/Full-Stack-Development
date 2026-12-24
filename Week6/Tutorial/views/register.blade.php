@extends('layout')
@section('title', 'Register')
@section('content')
<h2>Register</h2>
@if ($error)
    <p class="error">{{ $error }}</p>
@endif
<form method="post">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
@endsection
