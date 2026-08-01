<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platillo;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlatilloController extends Controller
{
    public function index()
    {
        $platillos = Platillo::with('categoria')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.platillos.index', compact('platillos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('admin.platillos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|max:255',
            'descripcion' => 'required',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required|integer|min:0',
            'destacado' => 'nullable|boolean',
        ]);

        $rutaImagen = null;

        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('platillos', 'public');
        }

        $estado = $request->stock > 0 ? 'disponible' : 'vendido';

        Platillo::create([
            'categoria_id' => $request->categoria_id,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'imagen' => $rutaImagen,
            'stock' => $request->stock,
            'destacado' => $request->boolean('destacado'),
            'estado' => $estado,
        ]);

        return redirect()
            ->route('admin.platillos.index')
            ->with('success', 'Platillo registrado correctamente.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Platillo $platillo)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view(
            'admin.platillos.edit',
            compact('platillo', 'categorias')
        );
    }

    public function update(Request $request, Platillo $platillo)
    {
        $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|max:255',
            'descripcion' => 'required',
            'precio' => 'required|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('imagen')) {

            if ($platillo->imagen) {
                Storage::disk('public')->delete($platillo->imagen);
            }

            $platillo->imagen = $request->file('imagen')
                ->store('platillos', 'public');
        }

        $platillo->update([
            'categoria_id' => $request->categoria_id,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'destacado' => $request->boolean('destacado'),
            'estado' => $request->stock > 0 ? 'disponible' : 'vendido',
            'imagen' => $platillo->imagen,
        ]);

        return redirect()
            ->route('admin.platillos.index')
            ->with('success', 'Platillo actualizado correctamente.');
    }

    public function destroy(Platillo $platillo)
    {
        if ($platillo->imagen) {
            Storage::disk('public')->delete($platillo->imagen);
        }

        $platillo->delete();

        return back()->with(
            'success',
            'Platillo eliminado correctamente.'
        );
    }
}