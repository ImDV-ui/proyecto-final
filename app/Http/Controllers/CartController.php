<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $freeShippingThreshold = 50.00;
        $shippingCost = $subtotal >= $freeShippingThreshold || $subtotal == 0 ? 0.00 : 4.95;
        $total = $subtotal + $shippingCost;
        $amountToFreeShipping = max(0, $freeShippingThreshold - $subtotal);

        return view('cart.index', compact('cart', 'subtotal', 'shippingCost', 'total', 'amountToFreeShipping'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'color' => ['nullable', 'string'],
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return back()->with('error', "Lo sentimos, solo disponemos de {$product->stock} unidades en stock de este artículo.");
        }

        $color = $request->color ?: ($product->colors[0] ?? 'Estándar');
        $cartKey = $product->id.'_'.md5($color);

        $cart = session()->get('cart', []);

        if (isset($cart[$cartKey])) {
            $newQuantity = $cart[$cartKey]['quantity'] + $request->quantity;
            if ($newQuantity > $product->stock) {
                return back()->with('error', "No puedes añadir más unidades. Stock disponible total: {$product->stock}.");
            }
            $cart[$cartKey]['quantity'] = $newQuantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'color' => $color,
                'quantity' => (int) $request->quantity,
                'image_url' => $product->image_url,
                'material' => $product->material,
                'stock' => $product->stock,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', "¡{$product->name} añadido a tu cesta con éxito!");
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->item_key])) {
            $product = Product::find($cart[$request->item_key]['product_id']);
            if ($product && $request->quantity > $product->stock) {
                return back()->with('error', "Stock máximo disponible para este modelo: {$product->stock} unidades.");
            }

            $cart[$request->item_key]['quantity'] = (int) $request->quantity;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Cesta actualizada.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_key' => ['required', 'string'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->item_key])) {
            unset($cart[$request->item_key]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Producto retirado de la cesta.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'La cesta ha sido vaciada.');
    }
}
