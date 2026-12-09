@extends('layouts.admin')

@section('title', 'Revisión de Encargo: ' . $customOrder->reference_code . ' - Admin Forge3D')
@section('page_title', 'Revisión y Asignación de Presupuesto 3D')

@section('admin_content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.custom_orders.index') }}" class="text-xs text-cyan-400 hover:underline flex items-center">
            &larr; <span class="ml-1">Volver al listado de encargos</span>
        </a>

        <div class="flex items-center space-x-2">
            <span class="text-xs text-slate-400">Estado actual:</span>
            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase
                @if($customOrder->status === 'solicitud_recibida') bg-amber-950 text-amber-400 border border-amber-500/30
                @elseif($customOrder->status === 'presupuestado') bg-cyan-950 text-cyan-300 border border-cyan-500/40
                @elseif($customOrder->status === 'aceptado_pagado') bg-emerald-950 text-emerald-400 border border-emerald-500/30
                @elseif($customOrder->status === 'en_impresion') bg-indigo-950 text-indigo-400 border border-indigo-500/30
                @else bg-slate-900 text-slate-300 border border-slate-700 @endif">
                {{ $customOrder->status_label }}
            </span>
        </div>
    </div>

    <!-- Client & Order Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Customer Info -->
        <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Datos del Cliente</h3>
            <div class="text-xs space-y-1">
                <div class="font-bold text-white text-sm">{{ $customOrder->user->name }}</div>
                <div class="text-cyan-400">{{ $customOrder->user->email }}</div>
                <div class="text-slate-300">Teléfono: {{ $customOrder->shipping_phone }}</div>
                <div class="text-slate-400 mt-2">
                    Entrega: {{ $customOrder->shipping_address }}, {{ $customOrder->shipping_postal_code }} {{ $customOrder->shipping_city }}
                </div>
            </div>
        </div>

        <!-- 3D Specifications -->
        <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Especificaciones Técnicas</h3>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <div>Material: <strong class="text-white">{{ $customOrder->material }}</strong></div>
                <div>Color: <strong class="text-white">{{ $customOrder->color }}</strong></div>
                <div>Relleno: <strong class="text-white">{{ $customOrder->infill_percentage }}%</strong></div>
                <div>Capa: <strong class="text-white">{{ $customOrder->layer_height }}</strong></div>
                <div class="col-span-2">Dimensiones: <strong class="text-white">{{ $customOrder->approx_dimensions }}</strong></div>
            </div>

            <!-- Uploaded file -->
            <div class="pt-2 border-t border-slate-800 flex items-center justify-between text-xs">
                <span class="text-slate-400">Archivo 3D:</span>
                @if($customOrder->file_path)
                    <a href="{{ Storage::url($customOrder->file_path) }}" target="_blank" class="text-cyan-400 font-mono font-bold hover:underline flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Descargar {{ $customOrder->file_original_name }}</span>
                    </a>
                @elseif($customOrder->file_original_name)
                    <span class="text-cyan-400 font-mono">{{ $customOrder->file_original_name }}</span>
                @else
                    <span class="text-slate-500">Sin archivo subido</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Customer description -->
    <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-2">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 font-mono">Descripción del Cliente para el Proyecto</h3>
        <p class="text-xs text-slate-300 leading-relaxed bg-slate-900/60 p-3 rounded-xl border border-slate-800">
            {{ $customOrder->description }}
        </p>
    </div>

    <!-- Admin Quotation & Status Form -->
    <form action="{{ route('admin.custom_orders.update', $customOrder->id) }}" method="POST" class="glass-panel rounded-2xl p-6 sm:p-8 border-2 border-cyan-500/30 space-y-6 shadow-2xl bg-slate-900">
        @csrf
        @method('PUT')

        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <h2 class="text-base font-bold text-white font-heading">Asignación de Precio, Viabilidad y Estado</h2>
            <span class="text-[10px] text-cyan-400 uppercase font-mono px-2 py-0.5 rounded bg-cyan-950 border border-cyan-500/30">Panel de Control</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="estimated_price" class="block text-xs font-semibold text-slate-300 mb-1">Precio Presupuestado de la Pieza (€) *</label>
                <input type="number" step="0.01" min="0" id="estimated_price" name="estimated_price" value="{{ old('estimated_price', $customOrder->estimated_price) }}" placeholder="Ej: 38.50" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold text-cyan-400 focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="shipping_cost" class="block text-xs font-semibold text-slate-300 mb-1">Coste Logístico de Envío (€)</label>
                <input type="number" step="0.01" min="0" id="shipping_cost" name="shipping_cost" value="{{ old('shipping_cost', $customOrder->shipping_cost) }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs font-mono text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-300 mb-1">Estado del Encargo *</label>
                <select id="status" name="status" required class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    <option value="solicitud_recibida" {{ old('status', $customOrder->status) === 'solicitud_recibida' ? 'selected' : '' }}>1. Solicitud Recibida</option>
                    <option value="presupuestado" {{ old('status', $customOrder->status) === 'presupuestado' ? 'selected' : '' }}>2. Presupuestado (Listo para Pago del Cliente)</option>
                    <option value="aceptado_pagado" {{ old('status', $customOrder->status) === 'aceptado_pagado' ? 'selected' : '' }}>3. Aceptado y Pagado</option>
                    <option value="en_impresion" {{ old('status', $customOrder->status) === 'en_impresion' ? 'selected' : '' }}>4. En Impresión 3D</option>
                    <option value="enviado" {{ old('status', $customOrder->status) === 'enviado' ? 'selected' : '' }}>5. Enviado por GLS</option>
                    <option value="entregado" {{ old('status', $customOrder->status) === 'entregado' ? 'selected' : '' }}>6. Entregado</option>
                    <option value="cancelado" {{ old('status', $customOrder->status) === 'cancelado' ? 'selected' : '' }}>Cancelado / No Viable</option>
                </select>
            </div>

            <div class="sm:col-span-3">
                <label for="admin_notes" class="block text-xs font-semibold text-slate-300 mb-1">Notas Técnicas del Ingeniero 3D (Visibles para el cliente en su perfil)</label>
                <textarea id="admin_notes" name="admin_notes" rows="3" placeholder="Indica al cliente la viabilidad, tipo de soporte a usar, orientación de capa óptima o cualquier recomendación..." class="w-full bg-slate-950 border border-slate-700 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-cyan-500 transition">{{ old('admin_notes', $customOrder->admin_notes) }}</textarea>
            </div>

            <div class="sm:col-span-3">
                <label for="tracking_number" class="block text-xs font-semibold text-slate-300 mb-1">Número de Seguimiento (si se envía)</label>
                <input type="text" id="tracking_number" name="tracking_number" value="{{ old('tracking_number', $customOrder->tracking_number) }}" placeholder="Ej: GLS-ES-99281734" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs font-mono text-cyan-300 focus:outline-none focus:border-cyan-500 transition">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end space-x-3">
            <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-cyan-400 to-teal-400 hover:from-cyan-300 hover:to-teal-300 text-slate-950 font-bold text-xs shadow-lg shadow-cyan-500/20 transition">
                Guardar Cambios y Notificar al Cliente
            </button>
        </div>
    </form>
</div>
@endsection
