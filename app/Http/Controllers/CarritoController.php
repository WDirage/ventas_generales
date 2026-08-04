<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Platillo;
use App\Models\Pedido;
use App\Models\DetallePedido;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito', []);

        $total = collect($carrito)->sum('subtotal');

        return view('carrito.index', compact('carrito', 'total'));
    }

    public function agregar(Request $request)
    {
        $request->validate([
            'platillo_id' => 'required|exists:platillos,id',
            'cantidad' => 'required|integer|min:1'
        ]);

        $platillo = Platillo::findOrFail($request->platillo_id);

        if ($platillo->stock < $request->cantidad) {

            return back()->with(
                'error',
                'No hay suficiente stock.'
            );
        }

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$platillo->id])) {

            $carrito[$platillo->id]['cantidad'] += $request->cantidad;

            $carrito[$platillo->id]['subtotal'] =
                $carrito[$platillo->id]['cantidad'] *
                $platillo->precio;

        } else {

            $carrito[$platillo->id] = [

                'platillo_id' => $platillo->id,

                'nombre' => $platillo->nombre,

                'precio' => $platillo->precio,

                'cantidad' => $request->cantidad,

                'subtotal' =>
                    $platillo->precio * $request->cantidad,

                'imagen' => $platillo->imagen

            ];
        }

        session()->put('carrito', $carrito);

        return redirect()
                ->route('carrito.index')
                ->with('success', 'Producto agregado al carrito.');
    }
    public function eliminar(Request $request)
    {
        $carrito = session()->get('carrito', []);

        unset($carrito[$request->platillo_id]);

        session()->put('carrito', $carrito);

        return back()->with(
            'success',
            'Producto eliminado.'
        );
    }
    public function vaciar()
    {
        session()->forget('carrito');

        return back()->with(
            'success',
            'Carrito vaciado.'
        );
    }
    public function actualizar(Request $request)
    {
        $request->validate([
            'platillo_id' => 'required',
            'cantidad' => 'required|integer|min:1'
        ]);

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$request->platillo_id])) {

            $platillo = Platillo::findOrFail($request->platillo_id);

            if ($request->cantidad > $platillo->stock) {

                return back()->with(
                    'error',
                    'Stock insuficiente.'
                );
            }

            $carrito[$request->platillo_id]['cantidad'] = $request->cantidad;

            $carrito[$request->platillo_id]['subtotal'] =
                $platillo->precio * $request->cantidad;

            session()->put('carrito', $carrito);
        }

        return back();
    }
    public function aumentar(Request $request)
    {
        $carrito = session()->get('carrito', []);

        if(isset($carrito[$request->platillo_id])){

            $platillo = Platillo::findOrFail($request->platillo_id);

            if($carrito[$request->platillo_id]['cantidad'] < $platillo->stock){

                $carrito[$request->platillo_id]['cantidad']++;

                $carrito[$request->platillo_id]['subtotal'] =
                    $carrito[$request->platillo_id]['cantidad'] *
                    $platillo->precio;
            }

            session()->put('carrito',$carrito);
        }

        return back();
    }
    public function disminuir(Request $request)
    {
        $carrito = session()->get('carrito', []);

        if(isset($carrito[$request->platillo_id])){

            $carrito[$request->platillo_id]['cantidad']--;

            if($carrito[$request->platillo_id]['cantidad'] <= 0){

                unset($carrito[$request->platillo_id]);

            }else{

                $platillo = Platillo::findOrFail($request->platillo_id);

                $carrito[$request->platillo_id]['subtotal'] =
                    $carrito[$request->platillo_id]['cantidad'] *
                    $platillo->precio;
            }

            session()->put('carrito',$carrito);
        }

        return back();
    }
    public function confirmar(Request $request)
    {
        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return back()->with(
                'error',
                'El carrito está vacío.'
            );
        }

        DB::beginTransaction();

        try {

            $total = collect($carrito)->sum('subtotal');

            $pedido = Pedido::create([

                'user_id' => auth()->id(),

                'codigo_pedido' => 'PED-' . strtoupper(uniqid()),

                'tipo_entrega' => $request->tipo_entrega,

                'lleva_taper' => $request->has('lleva_taper'),

                'observaciones' => $request->observaciones,

                'total' => $total,

                'estado' => 'pendiente'

            ]);

            foreach ($carrito as $item) {

                $platillo = Platillo::findOrFail($item['platillo_id']);

                if ($platillo->stock < $item['cantidad']) {

                    throw new \Exception(
                        'No hay stock suficiente para ' . $platillo->nombre
                    );
                }

                DetallePedido::create([

                    'pedido_id' => $pedido->id,

                    'platillo_id' => $platillo->id,

                    'cantidad' => $item['cantidad'],

                    'precio_unitario' => $platillo->precio,

                    'subtotal' => $item['subtotal']

                ]);

                $platillo->decrement(
                    'stock',
                    $item['cantidad']
                );
            }

            DB::commit();

            session()->forget('carrito');

            return redirect()
                ->route('pedidos.index')
                ->with(
                    'success',
                    'Pedido registrado correctamente.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}