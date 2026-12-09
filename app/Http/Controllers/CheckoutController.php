<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu cesta está vacía. Añade productos antes de tramitar el pedido.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $freeShippingThreshold = 50.00;
        $shippingCost = $subtotal >= $freeShippingThreshold ? 0.00 : 4.95;
        $total = $subtotal + $shippingCost;

        $user = Auth::user();

        return view('checkout.index', compact('cart', 'subtotal', 'shippingCost', 'total', 'user'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu cesta está vacía.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'in:tarjeta_simulada,bizum_simulado,contra_reembolso'],
            'notes' => ['nullable', 'string', 'max:500'],
            'rgpd_accepted' => ['accepted'],
        ], [
            'rgpd_accepted.accepted' => 'Debes aceptar las políticas de privacidad y condiciones de compra.',
            'customer_name.required' => 'El nombre completo es obligatorio.',
            'shipping_address.required' => 'La dirección de entrega es obligatoria.',
        ]);

        // Verificación de stock antes de confirmar
        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if (! $product || $product->stock < $item['quantity']) {
                $available = $product ? $product->stock : 0;

                return redirect()->route('cart.index')->with('error', "Lo sentimos, el producto {$item['name']} no tiene stock suficiente (Disponible: {$available}).");
            }
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shippingCost = $subtotal >= 50.00 ? 0.00 : 4.95;
        if ($validated['payment_method'] === 'contra_reembolso') {
            $shippingCost += 2.00; // Recargo por gestión de contra reembolso
        }
        $total = $subtotal + $shippingCost;

        $orderNumber = 'ORD-'.date('Y').'-'.strtoupper(Str::random(6));

        $order = DB::transaction(function () use ($validated, $cart, $subtotal, $shippingCost, $total, $orderNumber) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_postal_code' => $validated['shipping_postal_code'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_method'] === 'contra_reembolso' ? 'pending' : 'paid',
                'status' => 'pendiente',
                'tracking_number' => 'GLS-ES-'.rand(10000000, 99999999),
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'selected_color' => $item['color'] ?? null,
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // Descontar stock
                Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        // Vaciar carrito
        session()->forget('cart');

        return redirect()->route('order.show', $order->order_number)
            ->with('success', '¡Pago simulado verificado con éxito! Tu pedido ha sido confirmado.');
    }

    public function show(string $orderNumber)
    {
        $order = Order::with('items.product')->where('order_number', $orderNumber)->firstOrFail();

        // Si el pedido pertenece a un usuario registrado, solo él o el admin pueden verlo
        if ($order->user_id && Auth::check() && Auth::id() !== $order->user_id && ! Auth::user()->isAdmin()) {
            abort(403, 'No tienes permiso para ver este pedido.');
        }

        return view('checkout.confirmation', compact('order'));
    }
}
