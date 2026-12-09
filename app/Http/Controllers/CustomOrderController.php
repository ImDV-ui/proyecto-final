<?php

namespace App\Http\Controllers;

use App\Models\CustomOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CustomOrderController extends Controller
{
    public function create()
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('info', 'Para solicitar un encargo 3D a medida y dar seguimiento a tu presupuesto, inicia sesión o regístrate.');
        }

        $user = Auth::user();

        return view('custom_orders.create', compact('user'));
    }

    public function store(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'material' => ['required', 'string'],
            'color' => ['required', 'string', 'max:50'],
            'approx_dimensions' => ['nullable', 'string', 'max:100'],
            'infill_percentage' => ['required', 'integer', 'between:10,100'],
            'layer_height' => ['required', 'string'],
            'file' => ['nullable', 'file', 'max:25600'], // hasta 25MB (.stl, .obj, .zip, imágenes)
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_phone' => ['required', 'string', 'max:30'],
        ], [
            'title.required' => 'Indica un título o nombre para la pieza que necesitas.',
            'description.min' => 'Explica con un poco más de detalle el uso o características de la pieza.',
            'shipping_address.required' => 'La dirección es obligatoria para calcular los costes logísticos.',
        ]);

        $filePath = null;
        $originalFileName = null;

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $originalFileName = $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->store('custom_orders', 'public');
        }

        $referenceCode = 'ENC-'.date('Y').'-'.strtoupper(Str::random(5));

        $customOrder = CustomOrder::create([
            'reference_code' => $referenceCode,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'material' => $validated['material'],
            'color' => $validated['color'],
            'approx_dimensions' => $validated['approx_dimensions'] ?? 'A determinar según archivo',
            'infill_percentage' => $validated['infill_percentage'],
            'layer_height' => $validated['layer_height'],
            'file_path' => $filePath,
            'file_original_name' => $originalFileName,
            'estimated_price' => null,
            'shipping_cost' => 4.95,
            'total_price' => null,
            'status' => 'solicitud_recibida',
            'payment_status' => 'pendiente',
            'shipping_address' => $validated['shipping_address'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_postal_code' => $validated['shipping_postal_code'],
            'shipping_phone' => $validated['shipping_phone'],
        ]);

        return redirect()->route('custom_order.show', $customOrder->reference_code)
            ->with('success', '¡Tu solicitud de encargo 3D ha sido enviada con éxito! Nuestro equipo técnico revisará la viabilidad y te notificaremos en cuanto el presupuesto esté listo.');
    }

    public function show(string $referenceCode)
    {
        $customOrder = CustomOrder::where('reference_code', $referenceCode)->firstOrFail();

        // Acceso restringido al creador o al administrador
        if (Auth::id() !== $customOrder->user_id && ! (Auth::check() && Auth::user()->isAdmin())) {
            abort(403, 'No tienes permiso para consultar este encargo.');
        }

        return view('custom_orders.show', compact('customOrder'));
    }

    public function showPayment(string $referenceCode)
    {
        $customOrder = CustomOrder::where('reference_code', $referenceCode)->firstOrFail();

        if (Auth::id() !== $customOrder->user_id && ! (Auth::check() && Auth::user()->isAdmin())) {
            abort(403);
        }

        if ($customOrder->status !== 'presupuestado' || $customOrder->payment_status === 'pagado') {
            return redirect()->route('custom_order.show', $customOrder->reference_code)
                ->with('info', 'Este encargo no se encuentra pendiente de pago.');
        }

        return view('custom_orders.pay', compact('customOrder'));
    }

    public function processPayment(Request $request, string $referenceCode)
    {
        $customOrder = CustomOrder::where('reference_code', $referenceCode)->firstOrFail();

        if (Auth::id() !== $customOrder->user_id && ! (Auth::check() && Auth::user()->isAdmin())) {
            abort(403);
        }

        $request->validate([
            'payment_method' => ['required', 'in:tarjeta_simulada,bizum_simulado'],
        ]);

        $customOrder->update([
            'status' => 'aceptado_pagado',
            'payment_status' => 'pagado',
            'payment_method' => $request->payment_method,
            'paid_at' => now(),
        ]);

        return redirect()->route('custom_order.show', $customOrder->reference_code)
            ->with('success', '¡Pago simulado verificado con éxito! Tu encargo ha pasado al estado "Aceptado y Pagado" y comenzará a prepararse para impresión 3D.');
    }
}
