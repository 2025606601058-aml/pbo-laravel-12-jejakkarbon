<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Jejak Karbon')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('dashboard') }}">🌍 Jejak Karbon</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      @auth
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
        @if(auth()->user()->isAdmin())
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.factors.index') }}">Faktor Emisi</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.rewards.index') }}">Kelola Reward</a></li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('calculator') }}">Kalkulator</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('activities.index') }}">Aktivitas</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('offsets.index') }}">Offset</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('rewards.index') }}">Reward</a></li>
        @endif
          <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}">Laporan</a></li>
      </ul>
      <span class="navbar-text me-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">Logout</button>
      </form>
      @endauth
    </div>
  </div>
</nav>
<main class="container pb-5">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
  @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>