@extends('layouts.main')
@section('title', 'Carrito de Compras')
@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Carrito de Compras</h1>
            <p class="text-gray-500 mt-1">{{ count($carrito) }} item{{ count($carrito) != 1 ? 's' : '' }} en tu carrito</p>
        </div>
        @if(count($carrito) > 0)
            <form action="{{ route('carrito.vaciar') }}" method="POST" onsubmit="return confirm('¿Vaciar todo el carrito?')">
                @csrf
                <button type="submit" class="flex items-center space-x-2 bg-red-500 text-white px-5 py-3 rounded-xl font-semibold hover:bg-red-600 transition shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Vaciar Carrito</span>
                </button>
            </form>
        @endif
    </div>

    @if(count($carrito) === 0)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-16 text-center">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            <p class="text-gray-400 text-xl mb-2">Tu carrito está vacío</p>
            <p class="text-gray-400 mb-6">Explora nuestro catálogo y agrega vehículos</p>
            <a href="{{ route('vehiculos.index') }}" class="inline-flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-600 transition shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                <span>Ver Catálogo</span>
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-emerald-700 to-teal-600 text-white">
                            <th class="px-6 py-4 text-left text-sm font-semibold">Vehículo</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Modelo</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold">Precio Unit.</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Cantidad</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold">Subtotal</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($carrito as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    @if($item['foto'])
                                        <img src="{{ asset('storage/' . $item['foto']) }}" alt="{{ $item['modelo'] }}" class="w-20 h-14 object-cover rounded-xl shadow-sm">
                                    @else
                                        <div class="w-20 h-14 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-xs border border-dashed border-gray-300">N/A</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-800">{{ $item['modelo'] }}</td>
                                <td class="px-6 py-4 text-right font-medium text-gray-700">${{ number_format($item['precio'], 2) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center space-x-1 bg-gray-100 rounded-xl p-1">
                                        <form action="{{ route('carrito.disminuir', $item['id']) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white hover:bg-emerald-500 hover:text-white text-gray-600 font-bold transition shadow-sm" {{ $item['cantidad'] <= 1 ? 'disabled' : '' }}>-</button>
                                        </form>
                                        <span class="w-10 text-center font-bold text-emerald-700 text-lg">{{ $item['cantidad'] }}</span>
                                        <form action="{{ route('carrito.aumentar', $item['id']) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white hover:bg-emerald-500 hover:text-white text-gray-600 font-bold transition shadow-sm">+</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-emerald-600 text-lg">${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('carrito.eliminar', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition" title="Eliminar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50">
                            <td colspan="4" class="px-6 py-5 text-right text-xl font-bold text-gray-700">Total General:</td>
                            <td class="px-6 py-5 text-right text-2xl font-extrabold text-emerald-600">${{ number_format($total, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-emerald-100 p-8 mt-6 text-center">
                <svg class="w-16 h-16 text-emerald-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">¡Estás a punto de comprar!</h2>
                <p class="text-gray-500 mb-6">Total a pagar: <span class="font-extrabold text-emerald-600 text-3xl">${{ number_format($total, 2) }}</span></p>
                <form action="{{ route('carrito.comprar') }}" method="POST" onsubmit="return confirm('¿Confirmar la compra por ${{ number_format($total, 2) }}?')">
                    @csrf
                    <button type="submit" class="inline-flex items-center space-x-3 bg-gradient-to-r from-emerald-600 to-teal-500 text-white px-10 py-4 rounded-2xl font-bold text-lg hover:from-emerald-700 hover:to-teal-600 transition shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Confirmar Compra</span>
                    </button>
                </form>
            </div>
        </div>
    @endif
@endsection
