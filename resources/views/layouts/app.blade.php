<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Exhibition System</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #1a1208; font-family: 'Lato', sans-serif; color: #f0e6d0; min-height: 100vh; }
        nav { background: #0f0b05; border-bottom: 1px solid #b8963e; padding: 0 2rem; display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .nav-brand { font-family: 'Playfair Display', serif; font-size: 20px; color: #c9a84c; letter-spacing: 2px; text-decoration: none; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { color: #d4b896; font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; text-decoration: none; }
        .nav-links a:hover, .nav-links a.active { color: #c9a84c; }
        .nav-user { color: #c9a84c; font-size: 12px; letter-spacing: 1px; }
        .container { max-width: 1100px; margin: 0 auto; padding: 2rem; }
        .page-hero { text-align: center; padding: 2.5rem 0 2rem; border-bottom: 1px solid #3a2e1a; margin-bottom: 2rem; }
        .page-hero h1 { font-family: 'Playfair Display', serif; font-size: 32px; color: #c9a84c; letter-spacing: 4px; font-weight: 400; margin-bottom: 0.5rem; }
        .page-hero p { color: #8a7a62; font-size: 12px; letter-spacing: 2px; text-transform: uppercase; }
        .gold-divider { width: 60px; height: 1px; background: #b8963e; margin: 0.75rem auto; }
        .btn-gold { background: transparent; border: 1px solid #b8963e; color: #c9a84c; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; padding: 0.5rem 1.5rem; cursor: pointer; text-decoration: none; display: inline-block; transition: background 0.2s; }
        .btn-gold:hover { background: #b8963e; color: #0f0b05; }
        .btn-sm { border: 1px solid #b8963e; background: transparent; color: #c9a84c; font-size: 11px; letter-spacing: 1px; padding: 3px 10px; cursor: pointer; text-transform: uppercase; text-decoration: none; display: inline-block; }
        .btn-sm:hover { background: #b8963e; color: #0f0b05; }
        .btn-danger { border: 1px solid #6b2e2e; background: transparent; color: #c47a7a; font-size: 11px; letter-spacing: 1px; padding: 3px 10px; cursor: pointer; text-transform: uppercase; }
        .btn-danger:hover { background: #6b2e2e; color: #f0e6d0; }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; }
        .section-header h2 { font-family: 'Playfair Display', serif; font-size: 24px; color: #f0e6d0; font-weight: 400; }
        .museum-table { width: 100%; border-collapse: collapse; border: 1px solid #3a2e1a; }
        .museum-table thead tr { background: #231a0a; border-bottom: 1px solid #b8963e; }
        .museum-table th { padding: 0.75rem 1rem; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #c9a84c; font-weight: 400; text-align: left; }
        .museum-table td { padding: 0.85rem 1rem; font-size: 14px; border-bottom: 1px solid #2a2010; color: #d4b896; }
        .museum-table tr:last-child td { border-bottom: none; }
        .museum-table tr:hover td { background: #231a0a; }
        .museum-badge { background: #2a1f08; border: 1px solid #b8963e; color: #c9a84c; font-size: 11px; letter-spacing: 1px; padding: 2px 8px; text-transform: uppercase; white-space: nowrap; }
        .filter-bar { background: #231a0a; border: 1px solid #3a2e1a; padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
        .filter-bar label { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #8a7a62; white-space: nowrap; }
        .filter-bar select { background: #1a1208; border: 1px solid #b8963e; color: #f0e6d0; padding: 0.4rem 0.75rem; font-size: 13px; min-width: 220px; }
        .museum-card { background: #231a0a; border: 1px solid #3a2e1a; padding: 2rem; margin-bottom: 1.5rem; max-width: 520px; margin-left: auto; margin-right: auto; }
        .museum-card h2 { font-family: 'Playfair Display', serif; font-size: 20px; color: #c9a84c; font-weight: 400; margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid #3a2e1a; }
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #8a7a62; margin-bottom: 0.5rem; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; background: #1a1208; border: 1px solid #3a2e1a; color: #f0e6d0; padding: 0.6rem 0.75rem; font-size: 14px; font-family: 'Lato', sans-serif; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #b8963e; }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .invalid-feedback { color: #c47a7a; font-size: 12px; margin-top: 4px; }
        .form-actions { display: flex; gap: 1rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #3a2e1a; }
        .alert-success { background: #1a2e1a; border: 1px solid #3a6b3a; color: #7ac47a; padding: 0.75rem 1rem; margin-bottom: 1.5rem; font-size: 13px; letter-spacing: 1px; }
        .alert-info { background: #231a0a; border: 1px solid #3a2e1a; color: #8a7a62; padding: 1rem; font-size: 13px; letter-spacing: 1px; text-align: center; }
        .title-cell { font-family: 'Playfair Display', serif; color: #f0e6d0; }
        form.inline { display: inline; }
        .logout-btn { background: none; border: none; color: #d4b896; font-size: 12px; letter-spacing: 1.5px; text-transform: uppercase; cursor: pointer; font-family: 'Lato', sans-serif; }
        .logout-btn:hover { color: #c9a84c; }
    </style>
</head>
<body>

<nav>
    <a class="nav-brand" href="{{ route('exhibitions.index') }}">🏛 MUSEUM SYSTEM</a>
    <div class="nav-links">
        <a href="{{ route('exhibitions.index') }}" class="{{ request()->routeIs('exhibitions.*') ? 'active' : '' }}">Exhibitions</a>
        @auth
            <a href="{{ route('museums.index') }}" class="{{ request()->routeIs('museums.*') ? 'active' : '' }}">Museums</a>
        @endauth
    </div>
    <div class="nav-links">
        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @else
            <span class="nav-user">{{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        @endguest
    </div>
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>
