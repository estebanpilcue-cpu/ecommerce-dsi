@extends('layouts.app')

@section('title', 'Mis Pedidos')

@section('content')
<h3 class="mb-4"><i class="bi bi-bag-check"></i> Mis Pedidos</h3>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th># Pedido</th>
                    <th>Fecha</th>
                    <th>Dirección de envío</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pedidos as $pedido)
                    <tr>
                        <td class="fw-bold">#{{ $pedido->id }}</td>
                        <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $pedido->direccion_envio }}</td>
                        <td class="fw-semibold">${{ number_format($pedido->total, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $badge = match($pedido->estado) {
                                    'Pendiente' => 'bg-warning text-dark',
                                    'Procesando' => 'bg-info text-dark',
                                    'Enviado' => 'bg-primary',
                                    'Entregado' => 'bg-success',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $pedido->estado }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-sm btn-outline-dark">Ver detalle</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4">Todavía no has realizado ningún pedido.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection