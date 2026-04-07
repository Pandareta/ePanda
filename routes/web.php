<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pedido;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Models\User;
use App\Models\Customer;

Route::get('/', function () {
        $pedidos = Pedido::latest()->take(10)->get();
        $totalPedidos =  Pedido::count();
        $totalVentas = Pedido::sum('total');
        $totalUsuarios = User::count();
        $totalClientes = Customer::count();
        $estadoPedidos = Pedido::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->orderByRaw('FIELD(estado, "entregado", "enviado", "aprobado", "pendiente", "desaprobado")')
            ->get();
    return view('dashboard', compact('pedidos', 'totalPedidos', 'totalVentas', 'totalUsuarios', 'totalClientes', 'estadoPedidos'));
});
Route::resource('customers', CustomerController::class);
Route::resource('pedidos', PedidoController::class);
Route::resource('users', UserController::class);
Route::patch('pedidos/{pedido}/estado', [PedidoController::class, 'updateEstado'])->name('pedidos.updateEstado');