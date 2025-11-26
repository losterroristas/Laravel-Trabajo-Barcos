<?php

namespace App\Http\Controllers;

use App\Models\Barco;
use App\Models\Categoria;
use App\Http\Requests\BarcoRequest;
use Illuminate\Http\Request;

class BarcoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Index: buscador ordenamiento paginación
    public function index(Request $request)
    {
        $query = Barco::with('categoria');

        if ($buscar = $request->input('buscar')) {
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('capitan', 'like', "%{$buscar}%");
            });
        }

        if ($categoriaId = $request->input('categoria_id')) {
            $query->where('categoria_id', $categoriaId);
        }

        $sort = $request->input('sort', 'nombre');
        $dir = $request->input('dir', 'asc');

        // Campos permitidos para ordenar
        $validSorts = ['nombre', 'capacidad', 'capitan', 'categoria', 'created_at'];

        if (!in_array($sort, $validSorts)) {
            $sort = 'nombre';
        }

        if (!in_array($dir, ['asc', 'desc'])) {
            $dir = 'asc';
        }

        /** ORDEN POR CATEGORÍA*/
        if ($sort === 'categoria') {
            $query = Barco::select('barcos.*')
                ->join('categorias', 'categorias.id', '=', 'barcos.categoria_id')
                ->with('categoria')
                ->orderBy('categorias.nombre', $dir);
        } else {
            $query->orderBy($sort, $dir);
        }

        $barcos = $query->paginate(10)->appends($request->query());
        $categorias = Categoria::orderBy('nombre')->get();

        return view('barcos.index', compact('barcos', 'categorias', 'sort', 'dir', 'buscar', 'categoriaId'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('barcos.create', compact('categorias'));
    }

    public function store(BarcoRequest $request)
    {
        $validated = $request->validated();

        // Crear o buscar categoría escrita por el usuario
        $categoriaNombre = trim($validated['categoria']);
        $categoria = Categoria::firstOrCreate(
            ['nombre' => $categoriaNombre],
            ['descripcion' => null]
        );

        Barco::create([
            'nombre' => $validated['nombre'],
            'capacidad' => $validated['capacidad'],
            'capitan' => $validated['capitan'],
            'categoria_id' => $categoria->id,
        ]);

        return redirect()->route('barcos.index')->with('success', 'Barco creado correctamente.');
    }

    public function edit(Barco $barco)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('barcos.edit', compact('barco', 'categorias'));
    }

    public function show(Barco $barco)
    {
        return view('barcos.show', compact('barco'));
    }


    public function update(BarcoRequest $request, Barco $barco)
    {
        $validated = $request->validated();

        $categoriaNombre = trim($validated['categoria']);
        $categoria = Categoria::firstOrCreate(
            ['nombre' => $categoriaNombre],
            ['descripcion' => null]
        );

        $barco->update([
            'nombre' => $validated['nombre'],
            'capacidad' => $validated['capacidad'],
            'capitan' => $validated['capitan'],
            'categoria_id' => $categoria->id,
        ]);

        return redirect()->route('barcos.index')->with('success', 'Barco actualizado.');
    }

    public function destroy(Barco $barco)
    {
        $barco->delete();
        return redirect()->route('barcos.index')->with('success', 'Barco eliminado.');
    }
}
