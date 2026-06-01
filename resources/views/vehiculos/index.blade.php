@extends('layouts.main')
@section('title', 'Vehículos')
@section('content')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">
                @if(auth()->user()->esAdmin()) Gestión de Vehículos @else Catálogo de Vehículos @endif
            </h1>
            <p class="text-gray-500 mt-1">{{ $vehiculos->count() }} vehículo{{ $vehiculos->count() != 1 ? 's' : '' }} disponible{{ $vehiculos->count() != 1 ? 's' : '' }}</p>
        </div>
        @if(auth()->user()->esAdmin())
            <a href="{{ route('vehiculos.create') }}" class="flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-500 text-white px-5 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-600 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Nuevo Vehículo</span>
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('vehiculos.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1 relative">
                <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por modelo o marca..."
                    class="w-full border-2 border-gray-200 rounded-xl pl-12 pr-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition">
            </div>
            <div class="w-full md:w-56">
                <select name="marca_id" onchange="this.form.submit()"
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition appearance-none bg-white">
                    <option value="">Todas las marcas</option>
                    @foreach($marcas as $marca)
                        <option value="{{ $marca->id }}" {{ request('marca_id') == $marca->id ? 'selected' : '' }}>{{ $marca->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-gradient-to-r from-emerald-600 to-teal-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-600 transition shadow">
                <span class="hidden md:inline">Filtrar</span>
                <svg class="w-5 h-5 md:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
            </button>
            @if(request('search') || request('marca_id'))
                <a href="{{ route('vehiculos.index') }}" class="flex items-center justify-center px-4 py-3 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition font-medium">
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    @if($vehiculos->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-16 text-center">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <p class="text-gray-400 text-lg">No hay vehículos registrados</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($vehiculos as $vehiculo)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden group border border-gray-100">
                    <div class="relative overflow-hidden h-52">
                        @if($vehiculo->foto)
                            <img src="{{ asset('storage/' . $vehiculo->foto) }}" alt="{{ $vehiculo->modelo }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-bold text-emerald-700 shadow">
                            {{ $vehiculo->marca->nombre }}
                        </div>
                        @if(!auth()->user()->esAdmin())
                            <form action="{{ route('carrito.agregar', $vehiculo) }}" method="POST" class="absolute top-3 right-3">
                                @csrf
                                <button type="submit" class="bg-white/90 backdrop-blur-sm p-2.5 rounded-full hover:bg-emerald-500 hover:text-white transition shadow group/btn" title="Agregar al carrito">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">{{ $vehiculo->modelo }}</h3>
                                <p class="text-gray-500 text-sm">{{ $vehiculo->anio }}</p>
                            </div>
                            <span class="text-2xl font-extrabold text-emerald-600">${{ number_format($vehiculo->precio, 2) }}</span>
                        </div>
                        <div class="flex items-center space-x-4 text-sm text-gray-500 mb-5">
                            <span class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ number_format($vehiculo->kilometraje) }} km</span>
                            </span>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('vehiculos.show', $vehiculo) }}" class="flex-1 text-center bg-gray-100 text-gray-700 py-2.5 rounded-xl font-semibold hover:bg-emerald-500 hover:text-white transition">
                                Detalle
                            </a>
                            @if(auth()->user()->esAdmin())
                                <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="bg-amber-400 text-amber-900 p-2.5 rounded-xl hover:bg-amber-500 transition" title="Editar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar este vehículo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-100 text-red-600 p-2.5 rounded-xl hover:bg-red-500 hover:text-white transition" title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
