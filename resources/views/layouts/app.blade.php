<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> {{-- diseño responsive --}}
    <title>@yield('title', 'FoodBridge') · FoodBridge</title>
    {{-- Bootstrap 5.3 (MIT License) vía CDN: https://getbootstrap.com --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🌉 FoodBridge</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('donations.index') }}">Donaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('organizations.index') }}">Organizaciones</a></li>
                    @if(auth()->user()->hasRole('organization'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('pickup-points.index') }}">Puntos de recojo</a></li>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categorías</a></li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item"><span class="navbar-text me-3">{{ auth()->user()->name }} · {{ auth()->user()->role }}</span></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="btn btn-outline-light btn-sm">Salir</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrarse</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>

<footer class="text-center text-muted small py-3">FoodBridge · Rescate y donación de alimentos · Huancayo, Junín</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
