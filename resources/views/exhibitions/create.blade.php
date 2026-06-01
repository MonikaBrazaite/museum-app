@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>ADD EXHIBITION</h1>
        <div class="gold-divider"></div>
        <p>Add a new exhibition to the system</p>
    </div>

    <div class="museum-card">
        <h2>Exhibition Details</h2>
        <form method="POST" action="{{ route('exhibitions.store') }}">
            @csrf

            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Museum *</label>
                <select name="museum_id" required>
                    <option value="">— Select a Museum —</option>
                    @foreach ($museums as $museum)
                        <option value="{{ $museum->id }}" {{ old('museum_id') == $museum->id ? 'selected' : '' }}>
                            {{ $museum->name }}
                        </option>
                    @endforeach
                </select>
                @error('museum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Date *</label>
                <input type="date" name="date" value="{{ old('date') }}" required>
                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-gold">Save Exhibition</button>
                <a href="{{ route('exhibitions.index') }}" class="btn-gold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
