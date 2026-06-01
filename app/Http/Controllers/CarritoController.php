<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session()->get('carrito.' . Auth::id(), []);
        $total = 0;
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return view('carrito.index', compact('carrito', 'total'));
    }

    public function agregar(Vehiculo $vehiculo)
    {
        $carrito = session()->get('carrito.' . Auth::id(), []);

        $existe = false;
        foreach ($carrito as &$item) {
            if ($item['id'] === $vehiculo->id) {
                $item['cantidad']++;
                $existe = true;
                break;
            }
        }

        if (!$existe) {
            $carrito[] = [
                'id' => $vehiculo->id,
                'modelo' => $vehiculo->modelo,
                'precio' => $vehiculo->precio,
                'foto' => $vehiculo->foto,
                'cantidad' => 1,
            ];
        }

        session()->put('carrito.' . Auth::id(), $carrito);

        return redirect()->back()->with('success', 'Vehículo agregado al carrito.');
    }

    public function aumentar($itemId)
    {
        $carrito = session()->get('carrito.' . Auth::id(), []);

        foreach ($carrito as &$item) {
            if ($item['id'] == $itemId) {
                $item['cantidad']++;
                break;
            }
        }

        session()->put('carrito.' . Auth::id(), $carrito);

        return redirect()->route('carrito.index');
    }

    public function disminuir($itemId)
    {
        $carrito = session()->get('carrito.' . Auth::id(), []);

        foreach ($carrito as &$item) {
            if ($item['id'] == $itemId) {
                if ($item['cantidad'] > 1) {
                    $item['cantidad']--;
                }
                break;
            }
        }

        session()->put('carrito.' . Auth::id(), $carrito);

        return redirect()->route('carrito.index');
    }

    public function eliminar($itemId)
    {
        $carrito = session()->get('carrito.' . Auth::id(), []);

        $carrito = array_values(array_filter($carrito, function ($item) use ($itemId) {
            return $item['id'] != $itemId;
        }));

        session()->put('carrito.' . Auth::id(), $carrito);

        return redirect()->route('carrito.index')->with('success', 'Ítem eliminado del carrito.');
    }

    public function vaciar(Request $request)
    {
        session()->forget('carrito.' . Auth::id());

        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado correctamente.');
    }

    public function comprar(Request $request)
    {
        session()->forget('carrito.' . Auth::id());

        return redirect()->route('vehiculos.index')->with('success', '¡Compra realizada exitosamente! Gracias por tu compra.');
    }
}
