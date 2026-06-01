@extends('layouts.app')

@section('content')
    <div class="page-hero">
        <h1>MUSEUMS</h1>
        <div class="gold-divider"></div>
        <p>Manage museums in the system</p>
    </div>

    <div class="section-header">
        <div></div>
        <a href="{{ route('museums.create') }}" class="btn-gold">+ Add Museum</a>
    </div>

    @if ($museums->isEmpty())
        <div class="alert-info">No museums found. Add one to get started.</div>
    @else
        <table class="museum-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Exhibitions</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($museums as $museum)
                <tr>
                    <td style="color:#8a7a62">{{ $loop->iteration }}</td>
                    <td class="title-cell">{{ $museum->name }}</td>
                    <td>
                        <a href="{{ route('exhibitions.index', ['museum_id' => $museum->id]) }}"
                           class="museum-badge" style="text-decoration:none;">
                            {{ $museum->exhibitions_count }} exhibition(s)
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('museums.edit', $museum) }}" class="btn-sm">Edit</a>
                        <form action="{{ route('museums.destroy', $museum) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this museum? All linked exhibitions will also be deleted.')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
