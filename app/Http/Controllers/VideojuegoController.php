<?php

namespace App\Http\Controllers;

use App\Models\Videojuego;
use Illuminate\Http\Request;

class VideojuegoController extends Controller
{
    // --- Catalogo público ---
    public function index()
    {
        $videojuegos = Videojuego::paginate(10);
        return view('catalogo.index', compact('videojuegos'));
    }

    // --- Admin ---
    public function indexAdmin()
    {
        $videojuegos = Videojuego::all();
        return view('administrador/indexvideojuegos', compact('videojuegos'));
    }

    public function create()
    {
        return view('administrador.createvideojuego');
    }

    public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required|string|max:255',
        'precio' => 'required|numeric|min:0',
        'genero' => 'required|string|max:100',
        'desarrollador' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'clasificacion' => 'nullable|string|max:50',
        'imagen_url' => 'nullable|url'
    ]);

    Videojuego::create($request->only([
        'titulo', 'precio', 'genero', 'desarrollador', 'descripcion', 'clasificacion', 'imagen_url'
    ]));

    return redirect()->route('admin.videojuegos.index')->with('success', 'Videojuego agregado con éxito.');
}

    public function edit($id)
    {
        $videojuego = Videojuego::findOrFail($id);
        return view('administrador.editvideojuego', compact('videojuego'));
    }

    public function update(Request $request, $id)
    {
        $videojuego = Videojuego::findOrFail($id);
        $videojuego->update($request->only(['titulo', 'precio', 'genero', 'desarrollador', 'descripcion', 'clasificacion','imagen_url']));

        return redirect()->route('admin.videojuegos.index')->with('success', 'Videojuego actualizado correctamente.');
    }

    public function destroy($id)
    {
        Videojuego::destroy($id);
        return redirect()->route('admin.videojuegos.index')->with('success', 'Videojuego eliminado.');
    }

    // --- Compra desde catálogo ---
    public function compraDesdeCatalogo($id)
    {
        $videojuego = Videojuego::findOrFail($id);
        return view('catalogo.compra', compact('videojuego'));
    }
}
