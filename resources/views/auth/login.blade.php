@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>LOGIN</h1>
        <div class="gold-divider"></div>
        <p>Sign in to manage exhibitions</p>
    </div>

    <div class="museum-card">
        <h2>Welcome Back</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-gold">Login</button>
                <a href="{{ route('register') }}" class="btn-gold">Register</a>
            </div>
        </form>
    </div>
@endsection
