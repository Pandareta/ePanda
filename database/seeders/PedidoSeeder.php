<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pedido;

class PedidoSeeder extends Seeder
{

public function run()
{
    Pedido::create([
        'cliente' => 'Juan',
        'total' => 120,
        'estado' => 'Completado'
    ]);

    Pedido::create([
        'cliente' => 'Ana',
        'total' => 80,
        'estado' => 'Pendiente'
    ]);

    Pedido::create([
        'cliente' => 'Carlos',
        'total' => 200,
        'estado' => 'Cancelado'
    ]);
}
}
