<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tienda Virtual E-Commerce')</title>
    <!-- Tipografía moderna Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS e Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Estilos personalizados y animaciones -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-vibrant sticky-top shadow-sm">
        <div class="container py-1">
            <a class="navbar-brand fw-bold fs-4 navbar-brand-glow" href="{{ route('tienda.index') }}">
                <i class="bi bi-bag-heart-fill text-info me-1"></i> Mi Tienda DSI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link nav-link-animated {{ request()->routeIs('tienda.index') ? 'active fw-semibold' : '' }}" href="{{ route('tienda.index') }}">
                            Catálogo
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->esAdmin())
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-warning fw-semibold nav-link-animated" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-stars"></i> Panel Admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.categorias.index') }}"><i class="bi bi-tags me-2 text-primary"></i>Categorías</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.productos.index') }}"><i class="bi bi-box-seam me-2 text-primary"></i>Productos e Inventario</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.pedidos.index') }}"><i class="bi bi-truck me-2 text-primary"></i>Pedidos</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.clientes.index') }}"><i class="bi bi-people me-2 text-primary"></i>Clientes</a></li>
                                </ul>
                            </li>
                        @else
                            @php
                                $cantidadCarrito = auth()->user()->carrito?->detalles()->sum('cantidad') ?? 0;
                            @endphp
                            <li class="nav-item">
                                <a class="nav-link nav-link-animated {{ request()->routeIs('carrito.*') ? 'active fw-semibold' : '' }}" href="{{ route('carrito.index') }}">
                                    <i class="bi bi-cart3"></i> Mi Carrito
                                    @if($cantidadCarrito > 0)
                                        <span class="badge rounded-pill bg-danger ms-1">{{ $cantidadCarrito }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-animated {{ request()->routeIs('pedidos.*') ? 'active fw-semibold' : '' }}" href="{{ route('pedidos.index') }}">
                                    <i class="bi bi-bag-check"></i> Mis Pedidos
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link nav-link-animated" href="{{ route('login') }}">Iniciar sesión</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm px-3" href="{{ route('register') }}">Crear cuenta</a>
                        </li>
                    @else
                        <li class="nav-item d-flex align-items-center text-white me-2">
                            <i class="bi bi-person-circle fs-5 text-info me-2"></i>
                            <span class="fw-medium">{{ auth()->user()->name }}</span>
                            <span class="badge rounded-pill ms-2" style="background: rgba(255,255,255,0.16);">{{ ucfirst(auth()->user()->rol) }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm px-3">Salir</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido principal con animación de entrada -->
    <main class="container my-4 flex-grow-1 page-transition">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="navbar-vibrant text-white-50 text-center py-3 mt-auto">
        <small>Proyecto E-Commerce — Desarrollo de Software I | Universidad del Valle</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>