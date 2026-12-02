@extends('layouts.app')

@section('title', 'Mi Carrito de Compras')

@section('content')
<h3 class="mb-4"><i class="bi bi-cart3"></i> Mi Carrito de Compras</h3>

@if($carrito->detalles->isEmpty())
    <div class="card shadow-sm text-center p-5">
        <p class="fs-5 text-muted mb-3">Aún no has agregado productos a tu carrito.</p>
        <div>
            <a href="{{ route('tienda.index') }}" class="btn btn-primary">Ir al catálogo</a>
        </div>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th style="width: 160px;">Cantidad</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($carrito->detalles as $detalle)
                                <tr>
                                    <td class="fw-semibold">{{ $detalle->producto->nombre }}</td>
                                    <td>${{ number_format($detalle->producto->precio, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('carrito.actualizar', $detalle) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="cantidad" value="{{ $detalle->cantidad }}" min="1" max="{{ $detalle->producto->stock }}" class="form-control form-control-sm">
                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Actualizar">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="fw-bold">${{ number_format($detalle->cantidad * $detalle->producto->precio, 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('carrito.eliminar', $detalle) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Quitar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">Resumen del Pedido</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between fs-5 fw-bold mb-3">
                        <span>Total a pagar:</span>
                        <span class="text-success">${{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('pedidos.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dirección de entrega</label>
                            <textarea name="direccion_envio" class="form-control" rows="2" required>{{ old('direccion_envio', auth()->user()->direccion) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            <i class="bi bi-bag-check"></i> Confirmar Pedido
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection