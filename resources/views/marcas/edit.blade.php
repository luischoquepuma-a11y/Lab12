@extends('layouts.main')
@section('title', 'Editar Marca')
@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center space-x-4 mb-8">
            <a href="{{ route('marcas.index') }}" class="p-2 rounded-xl hover:bg-gray-200 transition">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-3xl font-extrabold text-gray-800">Editar Marca</h1>
                <p class="text-gray-500">{{ $marca->nombre }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <form action="{{ route('marcas.update', $marca) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="nombre" class="block text-gray-700 font-semibold mb-2">Nombre de la Marca</label>
                    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $marca->nombre) }}"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition @error('nombre') border-red-400 @enderror">
                    @error('nombre')
                        <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label for="pais_origen" class="block text-gray-700 font-semibold mb-2">País de Origen</label>
                    <input type="text" name="pais_origen" id="pais_origen" value="{{ old('pais_origen', $marca->pais_origen) }}"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition @error('pais_origen') border-red-400 @enderror">
                    @error('pais_origen')
                        <p class="text-red-500 text-sm mt-1.5 flex items-center space-x-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>{{ $message }}</span></p>
                    @enderror
                </div>

                <div class="flex space-x-4">
                    <button type="submit" class="flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-600 transition shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Actualizar Marca</span>
                    </button>
                    <a href="{{ route('marcas.index') }}" class="flex items-center space-x-2 bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">
                        <span>Cancelar</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
