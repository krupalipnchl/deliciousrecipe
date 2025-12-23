@extends('layouts.app')

@section('content')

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

@endsection
