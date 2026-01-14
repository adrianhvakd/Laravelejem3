<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $libros = Libro::paginate(5);
        return view('libros.index', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('libros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'titulo'   => 'required|max:60',
            'autor'    => 'required|max:255',
            'anio'     => 'required|integer|min:1900|max:2026',
            'prestado' => 'required|boolean',
        ]);
        Libro::create($validate);
        return redirect()->route('libros.index')->with('success', 'Libro creado con éxito');
    }

    /**
     * Display the specified resource.
     */
    public function show(Libro $libro)
    {
        return view('libros.show', compact('libro'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Libro $libro)
    {
        return view('libros.edit', compact('libro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libro $libro)
    {
        $validate = $request->validate([
            'titulo'   => 'required|max:60',
            'autor'    => 'required|max:255',
            'anio'     => 'required|integer|min:1900|max:2026',
            'prestado' => 'required|boolean',
        ]);
        $libro->update($validate);
        return redirect()->route('libros.index')->with('success', 'Libro actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libro $libro)
    {
        $libro->delete();
        return redirect()->route('libros.index')->with('success', 'Libro eliminado con éxito');
    }
}
