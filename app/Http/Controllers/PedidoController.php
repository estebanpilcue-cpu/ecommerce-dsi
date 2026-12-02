<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Pedido;
use App\Models\PedidoDetalle;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::where('usuario_id', Auth::id())
            ->latest()
            ->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function show(Pedido $pedido)
    {
        if ($pedido->usuario_id !== Auth::id()) {
            abort(403);
        }

        $pedido->load('detalles.producto');

        return view('pedidos.show', compact('pedido'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'direccion_envio' => 'required|string',
        ]);

        $carrito = Carrito::with('detalles.producto')
            ->where('usuario_id', Auth::id())
            ->first();

        if (!$carrito || $carrito->detalles->isEmpty()) {
            return redirect()->route('carrito.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        try {
            $pedido = DB::transaction(function () use ($request, $carrito) {
                $total = 0;

                // 1. Verificar disponibilidad real de stock antes de crear el pedido
                foreach ($carrito->detalles as $detalle) {
                    $producto = Producto::lockForUpdate()->find($detalle->producto_id);

                    if (!$producto || $producto->stock < $detalle->cantidad) {
                        throw new \Exception('Stock insuficiente para: ' . ($producto->nombre ?? 'Producto'));
                    }

                    $total += $producto->precio * $detalle->cantidad;
                }

                // 2. Crear la cabecera del pedido
                $pedido = Pedido::create([
                    'usuario_id' => Auth::id(),
                    'total' => $total,
                    'estado' => 'Pendiente',
                    'direccion_envio' => $request->direccion_envio,
                ]);

                // 3. Registrar detalles con precio histórico y descontar stock
                foreach ($carrito->detalles as $detalle) {
                    $producto = Producto::find($detalle->producto_id);

                    PedidoDetalle::create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad' => $detalle->cantidad,
                        'precio_unitario' => $producto->precio,
                    ]);

                    $producto->decrement('stock', $detalle->cantidad);
                }

                // 4. Vaciar el carrito del usuario
                $carrito->detalles()->delete();

                return $pedido;
            });

            return redirect()->route('pedidos.show', $pedido)
                ->with('success', '¡Pedido #' . $pedido->id . ' confirmado con éxito!');
        } catch (\Exception $e) {
            return redirect()->route('carrito.index')
                ->with('error', $e->getMessage());
        }
    }
}