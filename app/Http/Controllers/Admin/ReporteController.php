<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Platillo;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function index()
    {
        $platillosMasVendidos = DetallePedido::select(
                'platillo_id',
                DB::raw('SUM(cantidad) as vendidos')
            )
            ->with('platillo')
            ->groupBy('platillo_id')
            ->orderByDesc('vendidos')
            ->take(5)
            ->get();

        $clientesFrecuentes = Pedido::select(
                'user_id',
                DB::raw('COUNT(*) as pedidos')
            )
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('pedidos')
            ->take(5)
            ->get();

        $stockBajo = Platillo::where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        return view(
            'admin.reportes.index',
            compact(
                'platillosMasVendidos',
                'clientesFrecuentes',
                'stockBajo'
            )
        );
    }

    public function pdf()
    {
        $platillosMasVendidos = DetallePedido::select(
                'platillo_id',
                DB::raw('SUM(cantidad) as vendidos')
            )
            ->with('platillo')
            ->groupBy('platillo_id')
            ->orderByDesc('vendidos')
            ->take(10)
            ->get();

        $clientesFrecuentes = Pedido::select(
                'user_id',
                DB::raw('COUNT(*) as pedidos')
            )
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('pedidos')
            ->take(10)
            ->get();

        $stockBajo = Platillo::where('stock','<=',5)->get();

        $pdf = Pdf::loadView(
            'admin.reportes.pdf',
            compact(
                'platillosMasVendidos',
                'clientesFrecuentes',
                'stockBajo'
            )
        );

        return $pdf->download('Reporte_Restaurante.pdf');
    }
}
