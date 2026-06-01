<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehiculoController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehiculo::with('marca');

        if ($request->filled('marca_id')) {
            $query->where('marca_id', $request->marca_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('modelo', 'like', "%{$search}%")
                  ->orWhereHas('marca', function ($q) use ($search) {
                      $q->where('nombre', 'like', "%{$search}%");
                  });
            });
        }

        $vehiculos = $query->get();
        $marcas = Marca::all();
        return view('vehiculos.index', compact('vehiculos', 'marcas'));
    }

    public function create()
    {
        $marcas = Marca::all();
        return view('vehiculos.create', compact('marcas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:100|min:2',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'precio' => 'required|numeric|min:0',
            'kilometraje' => 'required|integer|min:0',
            'marca_id' => 'required|exists:marcas,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'modelo.required' => 'El modelo es obligatorio.',
            'modelo.min' => 'El modelo debe tener al menos 2 caracteres.',
            'modelo.max' => 'El modelo no puede exceder 100 caracteres.',
            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'anio.min' => 'El año mínimo es 1900.',
            'anio.max' => 'El año no puede ser mayor a ' . (date('Y') + 5) . '.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
            'kilometraje.required' => 'El kilometraje es obligatorio.',
            'kilometraje.integer' => 'El kilometraje debe ser un número entero.',
            'kilometraje.min' => 'El kilometraje no puede ser negativo.',
            'marca_id.required' => 'Debe seleccionar una marca.',
            'marca_id.exists' => 'La marca seleccionada no existe.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'La imagen debe ser JPG, JPEG, PNG o GIF.',
            'foto.max' => 'La imagen no puede superar los 2MB.',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('vehiculos', 'public');
        }

        Vehiculo::create($validated);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo creado correctamente.');
    }

    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load('marca');
        return view('vehiculos.show', compact('vehiculo'));
    }

    public function edit(Vehiculo $vehiculo)
    {
        $marcas = Marca::all();
        return view('vehiculos.edit', compact('vehiculo', 'marcas'));
    }

    public function update(Request $request, Vehiculo $vehiculo)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:100|min:2',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'precio' => 'required|numeric|min:0',
            'kilometraje' => 'required|integer|min:0',
            'marca_id' => 'required|exists:marcas,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'modelo.required' => 'El modelo es obligatorio.',
            'modelo.min' => 'El modelo debe tener al menos 2 caracteres.',
            'modelo.max' => 'El modelo no puede exceder 100 caracteres.',
            'anio.required' => 'El año es obligatorio.',
            'anio.integer' => 'El año debe ser un número entero.',
            'anio.min' => 'El año mínimo es 1900.',
            'anio.max' => 'El año no puede ser mayor a ' . (date('Y') + 5) . '.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min' => 'El precio no puede ser negativo.',
            'kilometraje.required' => 'El kilometraje es obligatorio.',
            'kilometraje.integer' => 'El kilometraje debe ser un número entero.',
            'kilometraje.min' => 'El kilometraje no puede ser negativo.',
            'marca_id.required' => 'Debe seleccionar una marca.',
            'marca_id.exists' => 'La marca seleccionada no existe.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'La imagen debe ser JPG, JPEG, PNG o GIF.',
            'foto.max' => 'La imagen no puede superar los 2MB.',
        ]);

        if ($request->hasFile('foto')) {
            if ($vehiculo->foto) {
                Storage::disk('public')->delete($vehiculo->foto);
            }
            $validated['foto'] = $request->file('foto')->store('vehiculos', 'public');
        }

        $vehiculo->update($validated);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
    }

    public function destroy(Vehiculo $vehiculo)
    {
        if ($vehiculo->foto) {
            Storage::disk('public')->delete($vehiculo->foto);
        }
        $vehiculo->delete();
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente.');
    }
}
