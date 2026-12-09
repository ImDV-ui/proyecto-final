@extends('layouts.admin')

@section('title', 'Pedido ' . $order->order_number . ' - Admin Forge3D')
@section('page_title', 'Detalles del Pedido: ' . $order->order_number)

@section('admin_content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-cyan-400 hover:underline flex items-center">
            &larr; <span class="ml-1">Volver al listado de pedidos</span>
        </a>
    </div>

    <!-- Client & Delivery Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-2 text-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Datos del Comprador</h3>
            <div class="font-bold text-white text-sm">{{ $order->customer_name }}</div>
            <div class="text-cyan-400">{{ $order->customer_email }}</div>
            <div class="text-slate-300">Tel: {{ $order->customer_phone }}</div>
            @if($order->notes)
                <div class="mt-2 p-2 rounded-lg bg-slate-900 border border-slate-800 text-slate-400">
                    Notas: {{ $order->notes }}
                </div>
            @endif
        </div>

        <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-2 text-xs">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Dirección de Envío</h3>
            <div class="text-slate-300">{{ $order->shipping_address }}</div>
            <div class="text-slate-300">{{ $order->shipping_postal_code }} {{ $order->shipping_city }}</div>
            <div class="pt-2 text-slate-400">Método de Pago: <strong class="text-white uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</strong></div>
        </div>
    </div>

    <!-- Items List -->
    <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Artículos Solicitados</h3>
        <div class="divide-y divide-slate-800/80">
            @foreach($order->items as $item)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-white">{{ $item->product_name }}</div>
                        <div class="text-slate-400 text-[11px]">Color: {{ $item->selected_color }} • Cantidad: {{ $item->quantity }} • Precio ud: {{ number_format($item->unit_price, 2, ',', '.') }} €</div>
                    </div>
                    <div class="font-mono font-bold text-white">{{ number_format($item->subtotal, 2, ',', '.') }} €</div>
                </div>
            @endforeach
        </div>

        <div class="pt-3 border-t border-slate-800 flex justify-between items-baseline text-xs">
            <span class="text-slate-400">Subtotal: {{ number_format($order->subtotal, 2, ',', '.') }} € | Envío: {{ number_format($order->shipping_cost, 2, ',', '.') }} €</span>
            <div>
                <span class="text-slate-400 mr-2">Total del Pedido:</span>
                <span class="text-xl font-extrabold text-cyan-400 font-heading">{{ $order->formatted_total }}</span>
            </div>
        </div>
    </div>

    <!-- Status & Tracking Form -->
    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="glass-panel rounded-2xl p-6 border border-cyan-500/30 bg-slate-900 space-y-6">
        @csrf
        @method('PUT')

        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <h3 class="text-sm font-bold text-white font-heading">Actualizar Estado y Logística</h3>
            <span class="text-[10px] text-cyan-400 font-mono">Modificación Inmediata</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div>
                <label for="status" class="block font-semibold text-slate-300 mb-1">Estado de Tramitación *</label>
                <select id="status" name="status" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-white focus:outline-none focus:border-cyan-500">
                    <option value="pendiente" {{ old('status', $order->status) === 'pendiente' ? 'selected' : '' }}>1. Pendiente</option>
                    <option value="en_preparacion" {{ old('status', $order->status) === 'en_preparacion' ? 'selected' : '' }}>2. En Preparación</option>
                    <option value="en_impresion" {{ old('status', $order->status) === 'en_impresion' ? 'selected' : '' }}>3. En Impresión 3D</option>
                    <option value="enviado" {{ old('status', $order->status) === 'enviado' ? 'selected' : '' }}>4. Enviado por Agencia</option>
                    <option value="entregado" {{ old('status', $order->status) === 'entregado' ? 'selected' : '' }}>5. Entregado</option>
                    <option value="cancelado" {{ old('status', $order->status) === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>

            <div>
                <label for="payment_status" class="block font-semibold text-slate-300 mb-1">Estado del Pago *</label>
                <select id="payment_status" name="payment_status" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-white focus:outline-none focus:border-cyan-500">
                    <option value="paid" {{ old('payment_status', $order->payment_status) === 'paid' ? 'selected' : '' }}>Pagado</option>
                    <option value="pending" {{ old('payment_status', $order->payment_status) === 'pending' ? 'selected' : '' }}>Pendiente</option>
                    <option value="failed" {{ old('payment_status', $order->payment_status) === 'failed' ? 'selected' : '' }}>Fallido</option>
                </select>
            </div>

            <div>
                <label for="tracking_number" class="block font-semibold text-slate-300 mb-1">Número de Seguimiento</label>
                <input type="text" id="tracking_number" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-white font-mono focus:outline-none focus:border-cyan-500">
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs transition">
                Actualizar Pedido
            </button>
        </div>
    </form>
</div>
@endsection
