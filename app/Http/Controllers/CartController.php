<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Http;

class CartController extends Controller
{
    // Añadir producto al carrito (sesión)
    public function add(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|exists:products,id'
        ]);

        $product = Product::find($data['id']);
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty']++;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'qty' => 1
            ];
        }

        session(['cart' => $cart]);

        $count = array_sum(array_column($cart, 'qty'));
        $total = array_sum(array_map(function($i){ return $i['price'] * $i['qty']; }, $cart));

        return response()->json(['success' => true, 'cart_count' => $count, 'cart_total' => $total]);
    }

    // Mostrar carrito
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_map(function($i){ return $i['price'] * $i['qty']; }, $cart));
        return view('cart', compact('cart', 'total'));
    }

    // Actualizar cantidad
    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer',
            'qty' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$data['id']])) {
            $cart[$data['id']]['qty'] = $data['qty'];
            session(['cart' => $cart]);
        }

        $count = array_sum(array_column($cart, 'qty'));
        $total = array_sum(array_map(function($i){ return $i['price'] * $i['qty']; }, $cart));

        return response()->json(['success' => true, 'cart_count' => $count, 'cart_total' => $total]);
    }

    // Eliminar producto del carrito
    public function remove(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer'
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$data['id']])) {
            unset($cart[$data['id']]);
            session(['cart' => $cart]);
        }

        $count = array_sum(array_column($cart, 'qty')) ?: 0;
        $total = array_sum(array_map(function($i){ return $i['price'] * $i['qty']; }, $cart));

        return response()->json(['success' => true, 'cart_count' => $count, 'cart_total' => $total]);
    }

}
