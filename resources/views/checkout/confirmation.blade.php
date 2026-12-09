@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number . ' Confirmado - Forge3D')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Success Badge & Heading -->
    <div class="text-center space-y-4 mb-10">
        <div class="w-16 h-16 mx-auto rounded-full bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shadow-xl shadow-emerald-500/20">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <span class="text-xs font-mono font-bold uppercase tracking-widest text-emerald-400 px-3 py-1 rounded-full bg-emerald-950/60 border border-emerald-500/30">
            ¡Pago Simulado Correcto!
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white font-heading">¡Gracias por tu pedido!</h1>
        <p class="text-xs sm:text-sm text-slate-400 max-w-md mx-auto">
            Hemos registrado tu orden y comenzaremos la preparación e impresión en nuestro taller.
        </p>
    </div>

    <!-- Printable Receipt Card -->
    <div id="receipt-area" class="glass-panel rounded-2xl p-6 sm:p-8 border border-slate-800 space-y-8 bg-slate-900/90 shadow-2xl">
        <!-- Receipt Top Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-800">
            <div>
                <span class="text-[10px] text-slate-400 uppercase tracking-wider">Número de Pedido</span>
                <div class="text-2xl font-extrabold text-white font-mono text-cyan-400">{{ $order->order_number }}</div>
                <div class="text-xs text-slate-400 mt-1">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-slate-950 text-emerald-400 border border-emerald-500/40">
                    Estado: {{ $order->status_label }}
                </span>
                <span class="px-3 py-1 rounded-lg text-xs font-mono bg-slate-950 text-cyan-300 border border-slate-700">
                    Tracking: {{ $order->tracking_number }}
                </span>
            </div>
        </div>

        <!-- 4-Step Order Tracking Visual -->
        <div class="py-4">
            <div class="text-xs font-bold text-white uppercase tracking-wider mb-4 font-heading">Seguimiento de Fabricación & Envío</div>
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
                <div class="p-2.5 rounded-xl bg-cyan-950/60 border border-cyan-500/40 text-cyan-300 font-semibold">
                    1. Recibido
                </div>
                <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-400">
                    2. Preparación G-Code
                </div>
                <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-400">
                    3. Impresión 3D
                </div>
                <div class="p-2.5 rounded-xl bg-slate-900 border border-slate-800 text-slate-400">
                    4. Reparto GLS
                </div>
            </div>
        </div>

        <!-- Customer & Shipping Data -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-800 text-xs">
            <div>
                <h3 class="font-bold text-white uppercase tracking-wider text-[11px] mb-2 text-slate-400">Dirección de Entrega</h3>
                <p class="text-white font-semibold">{{ $order->customer_name }}</p>
                <p class="text-slate-300">{{ $order->shipping_address }}</p>
                <p class="text-slate-300">{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</p>
                <p class="text-slate-400 mt-1">Tel: {{ $order->customer_phone }}</p>
            </div>

            <div>
                <h3 class="font-bold text-white uppercase tracking-wider text-[11px] mb-2 text-slate-400">Información del Pago</h3>
                <p class="text-slate-300">Método: <strong class="text-white uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</strong></p>
                <p class="text-slate-300">Estado: <span class="text-emerald-400 font-bold uppercase">{{ $order->payment_status === 'paid' ? 'Pagado (Simulación Verificada)' : 'Pendiente' }}</span></p>
                <p class="text-slate-400 mt-1">Email confirmación: {{ $order->customer_email }}</p>
                @if($order->notes)
                    <p class="text-slate-400 mt-2 bg-slate-950 p-2 rounded-lg border border-slate-800 text-[11px]">Notas: {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <div class="pt-4 border-t border-slate-800">
            <h3 class="font-bold text-white uppercase tracking-wider text-xs mb-3 font-heading">Desglose de Artículos</h3>
            <div class="divide-y divide-slate-800">
                @foreach($order->items as $item)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <div class="font-bold text-white">{{ $item->product_name }}</div>
                            <div class="text-[11px] text-slate-400">Color: {{ $item->selected_color ?: 'Estándar' }} • Cantidad: {{ $item->quantity }} ud.</div>
                        </div>
                        <div class="font-mono font-bold text-white">{{ number_format($item->subtotal, 2, ',', '.') }} €</div>
                    </div>
                @endforeach
            </div>

            <!-- Financial Totals -->
            <div class="pt-4 border-t border-slate-800 space-y-2 text-xs">
                <div class="flex justify-between text-slate-400">
                    <span>Subtotal:</span>
                    <span class="text-white">{{ number_format($order->subtotal, 2, ',', '.') }} €</span>
                </div>
                <div class="flex justify-between text-slate-400">
                    <span>Gastos de Envío:</span>
                    <span class="text-white">{{ $order->shipping_cost == 0 ? 'Gratis' : number_format($order->shipping_cost, 2, ',', '.') . ' €' }}</span>
                </div>
                <div class="pt-2 border-t border-slate-800 flex justify-between items-baseline">
                    <span class="text-sm font-bold text-white font-heading">Total Abonado:</span>
                    <span class="text-2xl font-extrabold text-cyan-400 font-heading">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
        <button type="button" onclick="window.print()" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 rounded-xl bg-slate-900 border border-slate-700 hover:border-slate-600 text-xs font-bold text-white transition">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Imprimir Comprobante</span>
        </button>

        @auth
            <a href="{{ route('profile.show') }}" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-bold text-white transition">
                <span>Ver en Mi Perfil</span>
            </a>
        @endauth

        <a href="{{ route('catalog.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-6 py-3 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 text-xs font-bold transition">
            <span>Seguir Comprando</span>
        </a>
    </div>
</div>
@endsection
