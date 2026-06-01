@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>ADD MUSEUM</h1>
        <div class="gold-divider"></div>
        <p>Add a new museum to the system</p>
    </div>

    <div class="museum-card">
        <h2>Museum Details</h2>
        <form method="POST" action="{{ route('museums.store') }}">
            @csrf

            <div class="form-group">
                <label>Museum Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-gold">Save Museum</button>
                <a href="{{ route('museums.index') }}" class="btn-gold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
