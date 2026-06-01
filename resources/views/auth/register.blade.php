@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>REGISTER</h1>
        <div class="gold-divider"></div>
        <p>Create an account to manage exhibitions</p>
    </div>

    <div class="museum-card">
        <h2>Create Account</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="password_confirmation" required>
                @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-gold">Register</button>
                <a href="{{ route('login') }}" class="btn-gold">Login</a>
            </div>
        </form>
    </div>
@endsection
