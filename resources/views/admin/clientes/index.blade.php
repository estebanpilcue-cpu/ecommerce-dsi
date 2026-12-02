@extends('layouts.app')

@section('title', 'Clientes Registrados')

@section('content')
<h3 class="mb-3">Clientes Registrados</h3>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Pedidos realizados</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td>
                        <td class="fw-semibold">{{ $cliente->name }}</td>
                        <td>{{ $cliente->email }}</td>
                        <td>{{ $cliente->telefono ?? '—' }}</td>
                        <td>{{ $cliente->direccion ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $cliente->pedidos_count }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-3">No hay clientes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection