@extends('layouts.app')

@section('title', 'Contact Us - Laundry Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Contact Us</h1>
        <p>Get in touch with us for any inquiries or questions</p>
    </div>
    
    <div class="contact-content">
        <!-- Contact Information -->
        <div class="contact-info">
            <h2>Contact Information</h2>
            <div class="info-card">
                <div class="info-item">
                    <i class="fas fa-user"></i>
                    <div>
                        <h4>Name</h4>
                        <p>{{ $contactInfo['name'] }}</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p><a href="mailto:{{ $contactInfo['email'] }}">{{ $contactInfo['email'] }}</a></p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Phone</h4>
                        <p><a href="tel:{{ $contactInfo['phone'] }}">{{ $contactInfo['phone'] }}</a></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="contact-form-wrapper">
            <h2>Send us a Message</h2>
            <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                @csrf
                
                <div class="form-group">
                    <label for="name">Your Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="email">Your Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                    @error('phone')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="message">Message <span class="required">*</span></label>
                    <textarea id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
                    @error('message')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

