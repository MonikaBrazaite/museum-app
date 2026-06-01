@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>EXHIBITIONS</h1>
        <div class="gold-divider"></div>
        <p>Explore curated collections across Lithuania</p>
    </div>

    <div class="section-header">
        <div></div>
        @auth
            <a href="{{ route('exhibitions.create') }}" class="btn-gold">+ Add Exhibition</a>
        @endauth
    </div>

    <div class="filter-bar">
        <label>Filter by Museum</label>
        <form method="GET" action="{{ route('exhibitions.index') }}" style="display:flex; gap:1rem; align-items:center; flex-wrap:wrap;">
            <select name="museum_id">
                <option value="">— All Museums —</option>
                @foreach ($museums as $museum)
                    <option value="{{ $museum->id }}" {{ $selectedMuseum == $museum->id ? 'selected' : '' }}>
                        {{ $museum->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn-gold">Filter</button>
            @if ($selectedMuseum)
                <a href="{{ route('exhibitions.index') }}" class="btn-gold">Clear</a>
            @endif
        </form>
    </div>

    @if ($exhibitions->isEmpty())
        <div class="alert-info">No exhibitions found.</div>
    @else
        <table class="museum-table">
            <thead>
            <tr>
                <th>Title</th>
                <th>Museum</th>
                <th>Date</th>
                <th>Description</th>
                @auth <th>Actions</th> @endauth
            </tr>
            </thead>
            <tbody>
            @foreach ($exhibitions as $exhibition)
                <tr>
                    <td class="title-cell">{{ $exhibition->title }}</td>
                    <td><span class="museum-badge">{{ $exhibition->museum->name }}</span></td>
                    <td style="color:#8a7a62">{{ $exhibition->date->format('Y-m-d') }}</td>
                    <td style="color:#8a7a62; font-size:13px;">{{ Str::limit($exhibition->description, 80) }}</td>
                    @auth
                        <td>
                            <a href="{{ route('exhibitions.edit', $exhibition) }}" class="btn-sm">Edit</a>
                            <form action="{{ route('exhibitions.destroy', $exhibition) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this exhibition?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-danger">Delete</button>
                            </form>
                        </td>
                    @endauth
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
