@extends('layouts.main')
@section('title', $vehiculo->modelo)
@section('content')
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <div class="relative h-[32rem] lg:h-auto overflow-hidden">
                @if($vehiculo->foto)
                    <img src="{{ asset('storage/' . $vehiculo->foto) }}" alt="{{ $vehiculo->modelo }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <svg class="w-32 h-32 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-xl shadow">
                    <span class="text-sm font-bold text-emerald-700">{{ $vehiculo->marca->nombre }}</span>
                </div>
            </div>

            <div class="p-10 lg:p-12 flex flex-col">
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">{{ $vehiculo->modelo }}</h1>
                            <p class="text-gray-500 text-lg flex items-center space-x-2">
                                <span>{{ $vehiculo->marca->nombre }}</span>
                                <span class="text-gray-300">•</span>
                                <span>{{ $vehiculo->anio }}</span>
                            </p>
                        </div>
                        <span class="text-4xl font-extrabold text-emerald-600">${{ number_format($vehiculo->precio, 2) }}</span>
                    </div>

                    <div class="grid grid-cols-3 gap-5 mb-8">
                        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl p-5 text-center border border-emerald-100">
                            <svg class="w-8 h-8 text-emerald-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Año</p>
                            <p class="text-lg font-bold text-gray-800">{{ $vehiculo->anio }}</p>
                        </div>
                        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-5 text-center border border-amber-100">
                            <svg class="w-8 h-8 text-amber-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Kilometraje</p>
                            <p class="text-lg font-bold text-gray-800">{{ number_format($vehiculo->kilometraje) }} km</p>
                        </div>
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-5 text-center border border-blue-100">
                            <svg class="w-8 h-8 text-blue-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                            <p class="text-xs text-gray-500 uppercase font-semibold">Origen</p>
                            <p class="text-lg font-bold text-gray-800">{{ $vehiculo->marca->pais_origen }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <h3 class="font-bold text-gray-700 mb-3">Información del vehículo</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between py-1 border-b border-gray-100">
                                <span class="text-gray-500">Modelo</span>
                                <span class="font-semibold text-gray-800">{{ $vehiculo->modelo }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-gray-100">
                                <span class="text-gray-500">Marca</span>
                                <span class="font-semibold text-gray-800">{{ $vehiculo->marca->nombre }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-gray-100">
                                <span class="text-gray-500">País</span>
                                <span class="font-semibold text-gray-800">{{ $vehiculo->marca->pais_origen }}</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-gray-500">Precio</span>
                                <span class="font-bold text-emerald-600">${{ number_format($vehiculo->precio, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3 pt-6 border-t border-gray-100">
                    @if(auth()->user()->esAdmin())
                        <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="flex items-center space-x-2 bg-amber-400 text-amber-900 px-5 py-3 rounded-xl font-semibold hover:bg-amber-500 transition shadow">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Editar</span>
                        </a>
                        <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" class="inline" onsubmit="return confirm('¿Está seguro de eliminar este vehículo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center space-x-2 bg-red-500 text-white px-5 py-3 rounded-xl font-semibold hover:bg-red-600 transition shadow">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Eliminar</span>
                            </button>
                        </form>
                    @else
                        <form action="{{ route('carrito.agregar', $vehiculo) }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-600 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                <span>Agregar al Carrito</span>
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('vehiculos.index') }}" class="flex items-center space-x-2 bg-gray-100 text-gray-700 px-5 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Volver</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
