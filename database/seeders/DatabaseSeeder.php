<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Usuario Administrador
        User::create([
            'name' => 'Administrador Tienda',
            'email' => 'admin@tienda.com',
            'password' => Hash::make('admin123'),
            'rol' => 'admin',
            'telefono' => '3001234567',
            'direccion' => 'Sede Principal',
        ]);

        // 2. Usuario Cliente de prueba
        User::create([
            'name' => 'Esteban Ramírez',
            'email' => 'cliente@tienda.com',
            'password' => Hash::make('cliente123'),
            'rol' => 'cliente',
            'telefono' => '3109876543',
            'direccion' => 'Calle 5 # 10-20',
        ]);

        // 3. Categorías de prueba
        $accesorios = Categoria::create([
            'nombre' => 'Accesorios',
            'descripcion' => 'Audífonos, teclados, ratones y periféricos.',
        ]);

        $ropa = Categoria::create([
            'nombre' => 'Ropa',
            'descripcion' => 'Camisetas, gorras y prendas urbanas.',
        ]);

        $calzado = Categoria::create([
            'nombre' => 'Calzado',
            'descripcion' => 'Zapatos deportivos y casuales.',
        ]);

        // 4. Productos de prueba
        Producto::create([
            'categoria_id' => $accesorios->id,
            'nombre' => 'Audífonos Bluetooth Pro',
            'descripcion' => 'Sonido estéreo con cancelación de ruido y batería de 20 horas.',
            'precio' => 120000,
            'stock' => 15,
        ]);

        Producto::create([
            'categoria_id' => $accesorios->id,
            'nombre' => 'Teclado Mecánico RGB',
            'descripcion' => 'Teclado compacto con switches mecánicos e iluminación personalizable.',
            'precio' => 185000,
            'stock' => 10,
        ]);

        Producto::create([
            'categoria_id' => $ropa->id,
            'nombre' => 'Camiseta Básica Algodón',
            'descripcion' => 'Camiseta 100% algodón disponible en varias tallas.',
            'precio' => 45000,
            'stock' => 30,
        ]);

        Producto::create([
            'categoria_id' => $calzado->id,
            'nombre' => 'Zapatos Deportivos Runner',
            'descripcion' => 'Suela liviana antideslizante ideal para uso diario.',
            'precio' => 210000,
            'stock' => 8,
        ]);
    }
}
