@extends('layouts.app')

@section('content')

<section class="hero">
    <div class="hero-content">
        <h1>Discover Delicious Recipes</h1>
        <p>From quick weeknight dinners to special occasion treats</p>
        <a href="{{ url('/recipes') }}" class="btn">Explore Recipes</a>
    </div>
</section>

<section class="newsletter">
    <h2>Join Our Foodie Community</h2>
    <p>Get weekly recipes delivered straight to your inbox</p>
    <form class="newsletter-form">
        <input type="email" class="newsletter-input" placeholder="Enter your email">
        <button class="newsletter-btn">Subscribe</button>
    </form>
</section>

<!-- about -->
 <section class="about-section">
    <h1>About Us</h1>
    <p>
        Welcome to <strong>Delicious Recipes</strong> — your go-to place for discovering
        and sharing amazing recipes from around the world.
    </p>
    <p>
        We believe cooking should be enjoyable, easy, and full of creativity.
        Our mission is to inspire home cooks to try something new every day.
    </p>
    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=900" class="about-img">
</section>
<!-- categories -->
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

<!-- recipe -->


<section class="recipes">
    <h2 class="section-title">Popular Recipes</h2>

    <div class="recipe-grid">
        <div class="recipe-card">
            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400" class="recipe-image">
            <div class="recipe-content">
                <h3 class="recipe-title">Classic Margherita Pizza</h3>
                <p class="recipe-description">
                    Traditional Italian pizza with mozzarella and basil.
                </p>
            </div>
        </div>

        <div class="recipe-card">
            <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=400" class="recipe-image">
            <div class="recipe-content">
                <h3 class="recipe-title">Fluffy Pancakes</h3>
                <p class="recipe-description">
                    Soft and fluffy pancakes for breakfast.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- contact -->


<section class="contact-section">
    <h2>Contact Us</h2>
    <p>Have questions or feedback? We'd love to hear from you!</p>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form class="contact-form" method="POST" action="{{ url('/contact') }}">
        @csrf
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button class="btn">Send Message</button>
    </form>
</section>


<!-- login -->


<section class="login-section">
    <h2>Login to Your Account</h2>

    <form class="login-form" method="POST" action="{{ url('/login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn">Login</button>
        <p>Don't have an account? <a href="{{ url('/register') }}">Register</a></p>
    </form>
</section>


<!-- register -->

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
