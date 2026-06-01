<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::all();
        return view('marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('marcas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|min:2',
            'pais_origen' => 'required|string|max:100|min:2',
        ], [
            'nombre.required' => 'El nombre de la marca es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
            'pais_origen.required' => 'El país de origen es obligatorio.',
            'pais_origen.min' => 'El país debe tener al menos 2 caracteres.',
            'pais_origen.max' => 'El país no puede exceder 100 caracteres.',
        ]);

        Marca::create($validated);

        return redirect()->route('marcas.index')->with('success', 'Marca creada correctamente.');
    }

    public function show(Marca $marca)
    {
        $marca->load('vehiculos');
        return view('marcas.show', compact('marca'));
    }

    public function edit(Marca $marca)
    {
        return view('marcas.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|min:2',
            'pais_origen' => 'required|string|max:100|min:2',
        ], [
            'nombre.required' => 'El nombre de la marca es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
            'pais_origen.required' => 'El país de origen es obligatorio.',
            'pais_origen.min' => 'El país debe tener al menos 2 caracteres.',
            'pais_origen.max' => 'El país no puede exceder 100 caracteres.',
        ]);

        $marca->update($validated);

        return redirect()->route('marcas.index')->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();
        return redirect()->route('marcas.index')->with('success', 'Marca eliminada correctamente.');
    }
}
