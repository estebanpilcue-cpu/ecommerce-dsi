<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tienda Virtual E-Commerce')</title>
    <!-- Bootstrap 5 CSS e Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('tienda.index') }}">
                <i class="bi bi-shop me-1"></i> Mi Tienda DSI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tienda.index') }}">Catálogo</a>
                    </li>
                    @auth
                        @if(auth()->user()->esAdmin())
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-warning fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear"></i> Panel Admin
                                </a>
                                <ul class="dropdown-menu">
                                      <li><a class="dropdown-item" href="{{ route('admin.categorias.index') }}">Categorías</a></li>
                                     <li><a class="dropdown-item" href="{{ route('admin.productos.index') }}">Productos e Inventario</a></li>
                                      <li><a class="dropdown-item" href="{{ route('admin.pedidos.index') }}">Pedidos</a></li>
                                     <li><a class="dropdown-item" href="{{ route('admin.clientes.index') }}">Clientes</a></li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('carrito.index') }}"><i class="bi bi-cart3"></i> Mi Carrito</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('pedidos.index') }}"><i class="bi bi-bag-check"></i> Mis Pedidos</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm ms-lg-2 mt-1 mt-lg-0" href="{{ route('register') }}">Registrarse</a>
                        </li>
                    @else
                        <li class="nav-item d-flex align-items-center text-white me-3">
                            <i class="bi bi-person-circle me-1"></i>
                            <span>{{ auth()->user()->name }}</span>
                            <span class="badge bg-secondary ms-2">{{ ucfirst(auth()->user()->rol) }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mensajes de alerta -->
    <main class="container my-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-white-50 text-center py-3 mt-auto">
        <small>Proyecto E-Commerce — Desarrollo de Software I | Universidad del Valle</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>