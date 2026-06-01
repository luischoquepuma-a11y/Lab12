@extends('layouts.main')
@section('title', 'Editar Vehículo')
@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('vehiculos.index') }}" class="p-2 rounded-xl hover:bg-gray-200 transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-3xl font-extrabold text-gray-800">Editar Vehículo</h1>
                <p class="text-gray-500">{{ $vehiculo->modelo }} ({{ $vehiculo->anio }})</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('vehiculos.update', $vehiculo) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="modelo" class="block text-gray-700 font-semibold mb-2">Modelo</label>
                        <input type="text" name="modelo" id="modelo" value="{{ old('modelo', $vehiculo->modelo) }}"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition @error('modelo') border-red-400 @enderror">
                        @error('modelo')
                            <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <div>
                        <label for="anio" class="block text-gray-700 font-semibold mb-2">Año</label>
                        <input type="number" name="anio" id="anio" value="{{ old('anio', $vehiculo->anio) }}"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition @error('anio') border-red-400 @enderror">
                        @error('anio')
                            <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <div>
                        <label for="precio" class="block text-gray-700 font-semibold mb-2">Precio ($)</label>
                        <input type="number" step="0.01" name="precio" id="precio" value="{{ old('precio', $vehiculo->precio) }}"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition @error('precio') border-red-400 @enderror">
                        @error('precio')
                            <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <div>
                        <label for="kilometraje" class="block text-gray-700 font-semibold mb-2">Kilometraje</label>
                        <input type="number" name="kilometraje" id="kilometraje" value="{{ old('kilometraje', $vehiculo->kilometraje) }}"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition @error('kilometraje') border-red-400 @enderror">
                        @error('kilometraje')
                            <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <div>
                        <label for="marca_id" class="block text-gray-700 font-semibold mb-2">Marca</label>
                        <select name="marca_id" id="marca_id"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition @error('marca_id') border-red-400 @enderror">
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id }}" {{ old('marca_id', $vehiculo->marca_id) == $marca->id ? 'selected' : '' }}>{{ $marca->nombre }}</option>
                            @endforeach
                        </select>
                        @error('marca_id')
                            <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                        @enderror
                    </div>

                    <div>
                        <label for="foto" class="block text-gray-700 font-semibold mb-2">Foto <span class="text-gray-400 font-normal">(dejar vacío para mantener)</span></label>
                        @if($vehiculo->foto)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $vehiculo->foto) }}" alt="Foto actual" class="w-40 h-28 object-cover rounded-xl shadow">
                            </div>
                        @else
                            <div class="mb-3 w-40 h-28 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-sm border border-dashed border-gray-300">Sin imagen</div>
                        @endif
                        <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-4 hover:border-emerald-400 transition text-center @error('foto') border-red-400 @enderror">
                            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/gif" class="absolute inset-0 opacity-0 cursor-pointer">
                            <svg class="w-6 h-6 text-gray-400 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-xs text-gray-500">Reemplazar imagen</p>
                        </div>
                        @error('foto')
                            <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex space-x-4">
                    <button type="submit" class="flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-600 transition shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Actualizar Vehículo</span>
                    </button>
                    <a href="{{ route('vehiculos.index') }}" class="flex items-center space-x-2 bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">
                        <span>Cancelar</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
