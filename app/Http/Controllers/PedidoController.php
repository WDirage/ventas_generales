<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Platillo;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
use App\Models\DetallePedido;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pedidos = Pedido::where('user_id', auth()->id())
                    ->latest()
                    ->paginate(10);

        return view(
            'pedidos.index',
            compact('pedidos')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $platillos = Platillo::where('estado','disponible')
                        ->where('stock','>',0)
                        ->get();

        return view('pedidos.create', compact('platillos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'platillo_id' => 'required|exists:platillos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $platillo = Platillo::findOrFail($request->platillo_id);

        if ($platillo->stock < $request->cantidad) {

            return back()->with(
                'error',
                'No existe suficiente stock.'
            );
        }

        DB::transaction(function () use ($request, $platillo) {

            $subtotal = $platillo->precio * $request->cantidad;

            $pedido = Pedido::create([

                'user_id' => auth()->id(),

                'codigo_pedido' => 'PED-'.time(),

                'tipo_entrega' => 'recoger',

                'lleva_taper' => false,

                'observaciones' => null,

                'total' => $subtotal,

                'estado' => 'pendiente',

            ]);

            DetallePedido::create([

                'pedido_id' => $pedido->id,

                'platillo_id' => $platillo->id,

                'cantidad' => $request->cantidad,

                'precio_unitario' => $platillo->precio,

                'subtotal' => $subtotal,

            ]);

            $platillo->decrement('stock', $request->cantidad);

        });

        return redirect()
                ->route('pedidos.index')
                ->with('success','Pedido registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        if ($pedido->user_id != auth()->id()) {
            abort(403);
        }

        $pedido->load('detalles.platillo');

        return view(
            'pedidos.show',
            compact('pedido')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
