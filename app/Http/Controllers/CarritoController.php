<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\CarritoDetalle;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    private function obtenerCarrito(): Carrito
    {
        return Carrito::firstOrCreate(['usuario_id' => Auth::id()]);
    }

    public function index()
    {
        $carrito = $this->obtenerCarrito();
        $carrito->load('detalles.producto');

        $total = $carrito->detalles->sum(function ($detalle) {
            return $detalle->cantidad * $detalle->producto->precio;
        });

        return view('carrito.index', compact('carrito', 'total'));
    }

    public function agregar(Request $request, Producto $producto)
    {
        $cantidad = max(1, (int) $request->input('cantidad', 1));

        if ($producto->stock < 1) {
            return back()->with('error', 'Este producto está agotado.');
        }

        $carrito = $this->obtenerCarrito();

        $detalle = CarritoDetalle::where('carrito_id', $carrito->id)
            ->where('producto_id', $producto->id)
            ->first();

        $nuevaCantidad = ($detalle ? $detalle->cantidad : 0) + $cantidad;

        if ($nuevaCantidad > $producto->stock) {
            return back()->with('error', 'No hay suficiente stock disponible (máximo: ' . $producto->stock . ').');
        }

        if ($detalle) {
            $detalle->update(['cantidad' => $nuevaCantidad]);
        } else {
            CarritoDetalle::create([
                'carrito_id' => $carrito->id,
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
            ]);
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function actualizar(Request $request, CarritoDetalle $detalle)
    {
        if ($detalle->carrito->usuario_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'cantidad' => 'required|integer|min:1',
        ]);

        if ($request->cantidad > $detalle->producto->stock) {
            return back()->with('error', 'Stock insuficiente. Disponible: ' . $detalle->producto->stock . ' unidades.');
        }

        $detalle->update(['cantidad' => $request->cantidad]);

        return back()->with('success', 'Cantidad actualizada.');
    }

    public function eliminar(CarritoDetalle $detalle)
    {
        if ($detalle->carrito->usuario_id !== Auth::id()) {
            abort(403);
        }

        $detalle->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }
}
