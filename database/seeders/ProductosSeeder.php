<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto_RD;

class ProductosSeeder extends Seeder
{
    public function run(): void
    {
        Producto_RD::create([
            'nombre' => 'Camiseta Otaku',
            'descripcion' => 'Camiseta con diseño anime',
            'precio' => 15.99,
            'stock' => 50,
        ]);

        Producto_RD::create([
            'nombre' => 'Figura Anime',
            'descripcion' => 'Figura coleccionable de acción',
            'precio' => 29.99,
            'stock' => 20,
        ]);
    }
}
