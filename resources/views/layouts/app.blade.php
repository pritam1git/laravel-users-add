<!DOCTYPE html>
<html>
<head>
    <title>Laravel Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Admin Test</a>
    <div>
        @auth
        <a href="{{ route('profile') }}" class="btn btn-sm btn-primary">Profile</a>
        <a href="{{ route('logout') }}" class="btn btn-sm btn-danger">Logout</a>
        @endauth
    </div>
  </div>
</nav>
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>
