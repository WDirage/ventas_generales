<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Platillo;
use App\Models\Reserva;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'platillos' => Platillo::count(),
            'pedidos' => Pedido::count(),
            'reservas' => Reserva::count(),
            'usuarios' => User::count(),
            'pendientes' => Pedido::where('estado', 'pendiente')->count(),
            'entregados' => Pedido::where('estado', 'entregado')->count(),
            'ventasHoy' => Pedido::whereDate(
                    'created_at',
                    Carbon::today()
                )
                ->where('estado', 'entregado')
                ->sum('total'),

            'ventasMes' => Pedido::whereMonth(
                    'created_at',
                    Carbon::now()->month
                )
                ->whereYear(
                    'created_at',
                    Carbon::now()->year
                )
                ->where('estado', 'entregado')
                ->sum('total'),
            'stockBajo' => Platillo::where('stock', '<=', 5)->count()
        ]);
    }
}