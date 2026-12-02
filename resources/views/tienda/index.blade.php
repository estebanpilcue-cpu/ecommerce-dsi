@extends('layouts.app')

@section('title', 'Catálogo de Productos')

@section('content')
<div class="p-4 mb-4 bg-dark text-white rounded-3 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold mb-1">Bienvenido a nuestra Tienda Virtual</h2>
            <p class="mb-0 text-white-50">Explora nuestro catálogo organizado por categorías y realiza tus pedidos en línea.</p>
        </div>
        <div class="col-md-5 mt-3 mt-md-0">
            <form action="{{ route('tienda.index') }}" method="GET" class="d-flex gap-2">
                @if(request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                <input type="text" name="buscar" class="form-control" placeholder="Buscar producto..." value="{{ request('buscar') }}">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </form>
        </div>
    </div>
</div>

<!-- Filtro por categorías -->
<div class="mb-4 d-flex flex-wrap gap-2">
    <a href="{{ route('tienda.index') }}" class="btn btn-sm {{ !request('categoria') ? 'btn-dark' : 'btn-outline-dark' }}">
        Todas
    </a>
    @foreach($categorias as $cat)
        <a href="{{ route('tienda.index', ['categoria' => $cat->id]) }}"
           class="btn btn-sm {{ request('categoria') == $cat->id ? 'btn-dark' : 'btn-outline-dark' }}">
            {{ $cat->nombre }}
        </a>
    @endforeach
</div>

<!-- Cuadrícula de productos -->
<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse($productos as $producto)
        <div class="col">
            <div class="card h-100 shadow-sm">
                @if($producto->imagen)
                    <img src="{{ asset('storage/' . $producto->imagen) }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $producto->nombre }}">
                @else
                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    <span class="badge bg-info text-dark align-self-start mb-2">{{ $producto->categoria->nombre }}</span>
                    <h5 class="card-title">{{ $producto->nombre }}</h5>
                    <p class="card-text text-muted small flex-grow-1">{{ Str::limit($producto->descripcion, 80) }}</p>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="fs-5 fw-bold text-primary">${{ number_format($producto->precio, 0, ',', '.') }}</span>
                        <span class="small {{ $producto->stock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $producto->stock > 0 ? 'Stock: ' . $producto->stock : 'Agotado' }}
                        </span>
                    </div>
                </div>

                <div class="card-footer bg-white border-top-0 pb-3">
                    @auth
                        @if(!auth()->user()->esAdmin())
                            @if($producto->stock > 0)
                                <form action="{{ route('carrito.agregar', $producto) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-cart-plus"></i> Agregar al carrito
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary w-100" disabled>Sin stock</button>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Inicia sesión para comprar</a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">No se encontraron productos con los filtros seleccionados.</div>
        </div>
    @endforelse
</div>
@endsection