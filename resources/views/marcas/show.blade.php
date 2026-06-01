@extends('layouts.main')
@section('title', $marca->nombre)
@section('content')
    <div class="flex items-center space-x-4 mb-8">
        <a href="{{ route('marcas.index') }}" class="p-2 rounded-xl hover:bg-gray-200 transition">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">{{ $marca->nombre }}</h1>
            <p class="text-gray-500 flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                <span>{{ $marca->pais_origen }}</span>
                <span class="text-gray-300">•</span>
                <span class="font-semibold text-emerald-600">{{ $marca->vehiculos->count() }} vehículo{{ $marca->vehiculos->count() != 1 ? 's' : '' }}</span>
            </p>
        </div>
    </div>

    @if($marca->vehiculos->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-16 text-center">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <p class="text-gray-400 text-lg">No hay vehículos de esta marca</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($marca->vehiculos as $vehiculo)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                    <div class="relative overflow-hidden h-48">
                        @if($vehiculo->foto)
                            <img src="{{ asset('storage/' . $vehiculo->foto) }}" alt="{{ $vehiculo->modelo }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-bold text-gray-800">{{ $vehiculo->modelo }}</h3>
                            <span class="text-lg font-bold text-emerald-600">${{ number_format($vehiculo->precio, 2) }}</span>
                        </div>
                        <p class="text-gray-500 text-sm flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $vehiculo->anio }} • {{ number_format($vehiculo->kilometraje) }} km</span>
                        </p>
                        <a href="{{ route('vehiculos.show', $vehiculo) }}" class="mt-4 inline-flex items-center space-x-1 text-emerald-600 hover:text-emerald-700 font-semibold text-sm">
                            <span>Ver detalle</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
