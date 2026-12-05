<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; min-height: 100vh; }
        .navbar { background: linear-gradient(90deg, #1e3a8a, #2563eb); box-shadow: 0 2px 8px rgba(0,0,0,.15); }
        .navbar a.text-white { text-decoration: none; padding: 4px 12px; border-radius: 20px; }
        .navbar a.text-white:hover, .navbar a.active { background: rgba(255,255,255,.2); }
        .panel { background: #fff; border-radius: 14px; padding: 24px; box-shadow: 0 4px 16px rgba(15,23,42,.08); }
        .panel h3 { font-weight: 700; color: #1e3a8a; }
        .table { margin-bottom: 0; vertical-align: middle; }
        .table th { background: #eff6ff; color: #1e3a8a; }
        .table tr:hover td { background: #f8fafc; }
        .btn { border-radius: 8px; }
    </style>
</head>
<body>
@auth
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container justify-content-start gap-3">
        <span class="navbar-brand">Inventaris</span>
        <a class="text-white {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">Barang</a>
        <a class="text-white {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
        <a class="text-white {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">Supplier</a>
        <form method="POST" action="{{ route('logout') }}" class="ms-auto">
            @csrf
            <button class="btn btn-sm btn-light">Logout</button>
        </form>
    </div>
</nav>
@endauth
<div class="container my-4">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <div class="panel table-responsive {{ request()->routeIs('login') ? 'mx-auto mt-5' : '' }}" style="{{ request()->routeIs('login') ? 'max-width: 420px' : '' }}">
        @yield('content')
    </div>
</div>
</body>
</html>
