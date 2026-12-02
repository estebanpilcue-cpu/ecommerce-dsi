@extends('layouts.app')

@section('title', 'Detalle Pedido #' . $pedido->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Detalle del Pedido #{{ $pedido->id }}</h3>
    <a href="{{ route('pedidos.index') }}" class="btn btn-secondary btn-sm">Volver a mis pedidos</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between gap-3">
        <div><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</div>
        <div><strong>Dirección:</strong> {{ $pedido->direccion_envio }}</div>
        <div><strong>Estado actual:</strong> <span class="badge bg-primary">{{ $pedido->estado }}</span></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Precio unitario (al comprar)</th>
                    <th>Cantidad</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedido->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->producto->nombre }}</td>
                        <td>${{ number_format($detalle->precio_unitario, 0, ',', '.') }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td class="text-end">${{ number_format($detalle->precio_unitario * $detalle->cantidad, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold fs-5">
                    <td colspan="3" class="text-end">Total pagado:</td>
                    <td class="text-end text-success">${{ number_format($pedido->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection