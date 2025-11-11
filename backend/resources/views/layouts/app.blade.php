<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Halcón')</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    html, body { height: 100%; }
    body { display:flex; flex-direction:column; min-height:100vh; }
    main { flex:1; padding-top:1rem; padding-bottom:1rem; }
    .nav-link.active { font-weight:600; color:#fff !important; background:#007bff; border-radius:4px; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="{{ route('public.search') }}">Halcón</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#nav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="nav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link {{ request()->routeIs('public.search') ? 'active':'' }}" href="{{ route('public.search') }}">Public search</a></li>
      @auth
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active':'' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*') ? 'active':'' }}" href="{{ route('orders.index') }}">Orders</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('users.*') ? 'active':'' }}" href="{{ route('users.index') }}">Users</a></li>
      @endauth
    </ul>
    <ul class="navbar-nav">
      @guest
        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
      @else
        <li class="nav-item"><a class="nav-link" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a></li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
      @endguest
    </ul>
  </div>
</nav>

<main class="container">
  @include('partials.flash')
  @yield('content')
</main>

<footer class="bg-light text-muted py-3">
  <div class="container d-flex justify-content-between">
    <small>Learning Outcome 2 — Halcón</small>
    <small>Author: Fernando Gorostieta Vargas</small>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
