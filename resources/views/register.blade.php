@extends('layouts.app')

@section('content')

<section class="login-section">
    <h2>Create Your Account</h2>

    <form class="login-form" method="POST" action="{{ url('/register') }}">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn">Register</button>

        <p>Already have an account? <a href="{{ url('/login') }}">Login</a></p>
    </form>
</section>

@endsection

