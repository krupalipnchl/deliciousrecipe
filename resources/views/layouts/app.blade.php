<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delicious Recipes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header>
    <nav>
        <a href="{{ url('/') }}" class="logo">Delicious Recipes</a>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/categories') }}">Categories</a></li>
            <li><a href="{{ url('/recipes') }}">Recipes</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>

            @auth
                <li><a href="{{ url('/logout') }}">Logout</a></li>
            @else
                <li><a href="{{ url('/login') }}">Login</a></li>
                <li><a href="{{ url('/register') }}">Register</a></li>
            @endauth
        </ul>
    </nav>
</header>

@yield('content')

<footer>
    <p>© 2025 Delicious Recipes.</p>
</footer>

</body>
</html>
