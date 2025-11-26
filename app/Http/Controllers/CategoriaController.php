<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CategoriaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // requiere login
    }

    public function index()
    {
        $categorias = Categoria::orderBy('nombre')->paginate(10);
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:50', // 🔥 máximo 50 caracteres
                'unique:categorias,nombre',
                'regex:/^[\p{L}\s\.\-]+$/u' // 🔥 solo letras, espacios, punto y guion
            ],
            'descripcion' => 'nullable|string|max:255',
        ],
        [
            'nombre.regex' => 'El nombre no puede contener números ni símbolos raros (solo letras, espacios y guiones).',
            'nombre.max'   => 'El nombre no puede superar los 50 caracteres.',
        ]);

        try {
            Categoria::create($data);
            return redirect()->route('categorias.index')->with('success', 'Categoría creada.');
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'No se pudo crear la categoría.']);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Error inesperado al crear la categoría.']);
        }
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:50', // 🔥 máximo 50
                "unique:categorias,nombre,{$categoria->id}",
                'regex:/^[\p{L}\s\.\-]+$/u' // 🔥 evitar números
            ],
            'descripcion' => 'nullable|string|max:255',
        ],
        [
            'nombre.regex' => 'El nombre no puede contener números.',
            'nombre.max'   => 'El nombre no puede superar los 50 caracteres.',
        ]);

        try {
            $categoria->update($data);
            return redirect()->route('categorias.index')->with('success', 'Categoría actualizada.');
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'No se pudo actualizar la categoría.']);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Error inesperado al actualizar la categoría.']);
        }
    }

    public function destroy(Categoria $categoria)
    {
        try {
            $categoria->delete();
            return redirect()->route('categorias.index')->with('success', 'Categoría eliminada.');
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'No se puede eliminar la categoría porque tiene recursos relacionados.']);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error inesperado al eliminar la categoría.']);
        }
    }
}
