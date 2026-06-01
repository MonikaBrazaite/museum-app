@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>EDIT EXHIBITION</h1>
        <div class="gold-divider"></div>
        <p>Update exhibition details</p>
    </div>

    <div class="museum-card">
        <h2>Exhibition Details</h2>
        <form method="POST" action="{{ route('exhibitions.update', $exhibition) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $exhibition->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Museum *</label>
                <select name="museum_id" required>
                    <option value="">— Select a Museum —</option>
                    @foreach ($museums as $museum)
                        <option value="{{ $museum->id }}" {{ old('museum_id', $exhibition->museum_id) == $museum->id ? 'selected' : '' }}>
                            {{ $museum->name }}
                        </option>
                    @endforeach
                </select>
                @error('museum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Date *</label>
                <input type="date" name="date" value="{{ old('date', $exhibition->date->format('Y-m-d')) }}" required>
                @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" required>{{ old('description', $exhibition->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-gold">Update Exhibition</button>
                <a href="{{ route('exhibitions.index') }}" class="btn-gold">Cancel</a>
            </div>
        </form>
    </div>
@endsection
