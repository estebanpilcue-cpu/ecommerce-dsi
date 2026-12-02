@extends('layouts.app')

@section('title', 'Gestión de Pedidos')

@section('content')
<h3 class="mb-3">Pedidos de la Tienda</h3>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th># Pedido</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th class="text-end">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pedidos as $pedido)
                    <tr>
                        <td class="fw-bold">#{{ $pedido->id }}</td>
                        <td>{{ $pedido->usuario->name }}</td>
                        <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                        <td>${{ number_format($pedido->total, 0, ',', '.') }}</td>
                        <td><span class="badge bg-primary">{{ $pedido->estado }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-dark">Gestionar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-3">Aún no se han realizado pedidos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection