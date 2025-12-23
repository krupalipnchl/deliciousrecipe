@extends('layouts.app')

@section('content')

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

@endsection

