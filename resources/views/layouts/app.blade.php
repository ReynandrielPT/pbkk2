<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Simple Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="{{ route('welcome') }}">CalcApp</a>
    <div>
      <ul class="navbar-nav ms-auto">
        @guest
        <li class="nav-item"><a class="nav-link" href="{{ route('login.show') }}">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('register.show') }}">Register</a></li>
        @else
        <li class="nav-item"><a class="nav-link" href="{{ route('calculator') }}">Calculator</a></li>
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-link nav-link" type="submit">Logout</button>
          </form>
        </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    @yield('content')
</div>
</body>
</html>
