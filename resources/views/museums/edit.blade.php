@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>EDIT MUSEUM</h1>
        <div class="gold-divider"></div>
        <p>Update museum details</p>
    </div>

    <div class="museum-card">
        <h2>Museum Details</h2>
        <form method="POST" action="{{ route('museums.update', $museum) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Museum Name *</label>
                <input type="text" name="name" value="{{ old('name', $museum->name) }}" required autofocus>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-gold">Update Museum</button>
                <a href="{{ route('museums.index') }}" class="btn-gold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
