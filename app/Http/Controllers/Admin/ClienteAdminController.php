<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ClienteAdminController extends Controller
{
    public function index()
    {
        $clientes = User::where('rol', 'cliente')
            ->withCount('pedidos')
            ->latest()
            ->get();

        return view('admin.clientes.index', compact('clientes'));
    }
}