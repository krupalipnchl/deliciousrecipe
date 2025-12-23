@extends('layouts.app')

@section('content')

<section class="login-section">
    <h2>Login to Your Account</h2>

    <form class="login-form" method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn">Login</button>
        <p>Don't have an account? <a href="{{ url('/register') }}">Register</a></p>
    </form>
</section>

@endsection

