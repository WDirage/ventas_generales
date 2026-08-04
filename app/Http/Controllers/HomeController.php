<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Platillo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $platillos = Platillo::with('categoria')
            ->where('estado','disponible')
            ->when($request->categoria,function($q) use($request){
                $q->where(
                    'categoria_id',
                    $request->categoria
                );
            })

            ->orderByDesc('destacado')
            ->paginate(9)
            ->withQueryString();

        return view(
            'home',
            compact(
                'categorias',
                'platillos'
            )
        );
    }
}