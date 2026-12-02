@extends('layouts.app')

@section('title', 'Detalle del Pedido #' . $pedido->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Pedido #{{ $pedido->id }}</h3>
    <a href="{{ route('admin.pedidos.index') }}" class="btn btn-secondary btn-sm">Volver</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-dark text-white">Datos del Cliente y Envío</div>
            <div class="card-body">
                <p class="mb-1"><strong>Cliente:</strong> {{ $pedido->usuario->name }}</p>
                <p class="mb-1"><strong>Correo:</strong> {{ $pedido->usuario->email }}</p>
                <p class="mb-1"><strong>Teléfono:</strong> {{ $pedido->usuario->telefono ?? 'N/A' }}</p>
                <p class="mb-0"><strong>Dirección de envío:</strong> {{ $pedido->direccion_envio }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-dark text-white">Actualizar Estado del Pedido</div>
            <div class="card-body">
                <form action="{{ route('admin.pedidos.estado', $pedido) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="estado" class="form-select">
                        @foreach(['Pendiente', 'Procesando', 'Enviado', 'Entregado'] as $estado)
                            <option value="{{ $estado }}" {{ $pedido->estado === $estado ? 'selected' : '' }}>
                                {{ $estado }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">Productos Comprados</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio Unitario</th>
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
                <tr class="table-light fw-bold">
                    <td colspan="3" class="text-end">Total Pedido:</td>
                    <td class="text-end">${{ number_format($pedido->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection