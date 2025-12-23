<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Delicious Recipes</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header> 
    <nav>
        <a href="{{ url('/') }}" class="logo">Delicious Recipes</a>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/categories') }}" class="active">Categories</a></li>
            <li><a href="{{ url('/recipes') }}">Recipes</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
            <li><a href="{{ url('/login') }}">Login</a></li>
            <li><a href="{{ url('/register') }}">Register</a></li>
        </ul>
    </nav>
</header>

<section class="categories" id="categories">
    <h2 class="section-title">Browse by Category</h2>

    <div class="category-grid">

        <div class="category-card">
            <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400" alt="Breakfast">
            <div class="category-overlay">
                <div class="category-name">Breakfast</div>
            </div>
        </div>

        <div class="category-card">
            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=400" alt="Dinner">
            <div class="category-overlay">
                <div class="category-name">Dinner</div>
            </div>
        </div>

        <div class="category-card">
            <img src="https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400" alt="Desserts">
            <div class="category-overlay">
                <div class="category-name">Desserts</div>
            </div>
        </div>

        <div class="category-card">
            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400" alt="Healthy">
            <div class="category-overlay">
                <div class="category-name">Healthy</div>
            </div>
        </div>

        <div class="category-card">
            <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=400" alt="Italian">
            <div class="category-overlay">
                <div class="category-name">Italian</div>
            </div>
        </div>

        <div class="category-card">
            <img src="https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400" alt="Asian">
            <div class="category-overlay">
                <div class="category-name">Asian</div>
            </div>
        </div>

    </div>
</section>

<footer>
    <p>© 2025 Delicious Recipes.</p>
</footer>

</body>
</html>
