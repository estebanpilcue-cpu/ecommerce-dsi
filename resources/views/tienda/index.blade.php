@extends('layouts.app')

@section('title', 'Catálogo de Productos')

@section('content')
<!-- Banner Hero con tonos vivos -->
<div class="p-4 p-md-5 mb-4 text-white hero-vibrant">
    <div class="row align-items-center position-relative">
        <div class="col-md-7">
            <span class="badge rounded-pill mb-2 px-3 py-2" style="background: rgba(255,255,255,0.18);">
                <i class="bi bi-lightning-charge-fill text-warning"></i> Nuevas colecciones disponibles
            </span>
            <h1 class="fw-bold mb-2">Explora nuestra Tienda Virtual</h1>
            <p class="mb-0 text-white-50 fs-6">Filtra por categoría, agrega tus favoritos al carrito y recibe tu pedido sin complicaciones.</p>
        </div>
        <div class="col-md-5 mt-4 mt-md-0">
            <form action="{{ route('tienda.index') }}" method="GET" class="d-flex gap-2 bg-white p-2 rounded-4 shadow">
                @if(request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                <input type="text" name="buscar" class="form-control border-0 shadow-none" placeholder="¿Qué estás buscando hoy?" value="{{ request('buscar') }}">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Filtro por categorías con pastillas interactivas -->
<div class="mb-4 d-flex flex-wrap align-items-center gap-2">
    <span class="text-muted fw-semibold small me-1"><i class="bi bi-funnel"></i> Categorías:</span>
    <a href="{{ route('tienda.index') }}" class="category-pill {{ !request('categoria') ? 'active' : '' }}">
        Todas
    </a>
    @foreach($categorias as $cat)
        <a href="{{ route('tienda.index', ['categoria' => $cat->id]) }}"
           class="category-pill {{ request('categoria') == $cat->id ? 'active' : '' }}">
            {{ $cat->nombre }}
        </a>
    @endforeach
</div>

<!-- Cuadrícula de productos con elevación al pasar el puntero -->
<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse($productos as $producto)
        <div class="col">
            <div class="card h-100 product-card">
                <div class="product-img-box">
                    @if($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
                    @else
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="color: #818cf8;">
                            <i class="bi bi-box2-heart fs-1"></i>
                            <small class="fw-medium mt-1">{{ $producto->categoria->nombre }}</small>
                        </div>
                    @endif
                </div>

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge-categoria">{{ $producto->categoria->nombre }}</span>
                        <span class="small fw-semibold {{ $producto->stock > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi {{ $producto->stock > 0 ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                            {{ $producto->stock > 0 ? $producto->stock . ' disp.' : 'Agotado' }}
                        </span>
                    </div>

                    <h5 class="card-title fw-bold mb-1">{{ $producto->nombre }}</h5>
                    <p class="card-text text-muted small flex-grow-1">{{ Str::limit($producto->descripcion, 80) }}</p>

                    <div class="mt-2 pt-2 border-top d-flex align-items-baseline justify-content-between">
                        <span class="small text-muted">Precio</span>
                        <span class="fs-4 precio-vivo">${{ number_format($producto->precio, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="card-footer bg-white border-top-0 pb-3 px-3">
                    @auth
                        @if(!auth()->user()->esAdmin())
                            @if($producto->stock > 0)
                                <form action="{{ route('carrito.agregar', $producto) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 py-2">
                                        <i class="bi bi-cart-plus me-1"></i> Agregar al carrito
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary w-100 py-2" disabled>Sin stock</button>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Inicia sesión para comprar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info border-0 shadow-sm rounded-4 text-center py-4">
                No se encontraron productos con los filtros seleccionados.
            </div>
        </div>
    @endforelse
</div>
@endsection