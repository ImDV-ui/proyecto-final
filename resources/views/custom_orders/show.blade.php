@extends('layouts.app')

@section('title', 'Seguimiento de Encargo 3D: ' . $customOrder->reference_code . ' — FORGE 3D')

@section('content')
<div class="border-b border-[#E2DDD6] bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center space-x-2 font-mono text-xs text-[#6B6862] mb-2">
            <a href="{{ route('home') }}" class="hover:text-[#171614]">INICIO</a>
            <span>/</span>
            <a href="{{ route('profile.show') }}" class="hover:text-[#171614]">PERFIL</a>
            <span>/</span>
            <span class="text-[#D9531E] font-bold">{{ $customOrder->reference_code }}</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
            <h1 class="text-3xl font-bold text-[#171614] tracking-tight">{{ $customOrder->title }}</h1>
            <span class="font-mono text-xs text-[#6B6862]">REF // {{ $customOrder->reference_code }}</span>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Top Status Card Editorial -->
    <div class="bg-white border border-[#171614] p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[#171614]">
            <div>
                <span class="font-mono text-[10px] text-[#6B6862] uppercase tracking-wider block">EXPEDIENTE TÉCNICO</span>
                <span class="font-mono text-2xl font-bold text-[#171614]">{{ $customOrder->reference_code }}</span>
            </div>

            <div class="flex flex-col sm:items-end">
                <span class="font-mono text-[10px] text-[#6B6862] uppercase">Fase de Producción</span>
                <span class="mt-1 badge-technical 
                    @if($customOrder->status === 'solicitud_recibida') bg-[#F2EFEB] text-[#171614] border-[#171614]
                    @elseif($customOrder->status === 'presupuestado') badge-rust
                    @elseif($customOrder->status === 'aceptado_pagado') bg-[#171614] text-white border-[#171614]
                    @elseif($customOrder->status === 'en_impresion') bg-[#D9531E] text-white border-[#D9531E]
                    @elseif($customOrder->status === 'enviado' || $customOrder->status === 'entregado') bg-[#171614] text-white border-[#171614]
                    @else bg-[#FDF2F2] text-red-700 border-red-700 @endif">
                    {{ strtoupper($customOrder->status_label) }}
                </span>
            </div>
        </div>

        <!-- 5-Step Progress Bar Editorial -->
        <div>
            <div class="font-mono text-xs font-bold text-[#171614] uppercase mb-4">// CONTROL DE FASES EN TALLER</div>
            @php
                $step = $customOrder->step_index;
            @endphp
            <div class="grid grid-cols-5 gap-2 text-center font-mono text-[10px]">
                <div class="p-2 border {{ $step >= 1 ? 'bg-[#171614] text-white border-[#171614] font-bold' : 'bg-[#F9F8F6] text-[#6B6862] border-[#E2DDD6]' }}">
                    01. SOLICITUD
                </div>
                <div class="p-2 border {{ $step >= 2 ? 'bg-[#171614] text-white border-[#171614] font-bold' : 'bg-[#F9F8F6] text-[#6B6862] border-[#E2DDD6]' }}">
                    02. REVISIÓN
                </div>
                <div class="p-2 border {{ $step >= 3 ? 'bg-[#171614] text-white border-[#171614] font-bold' : 'bg-[#F9F8F6] text-[#6B6862] border-[#E2DDD6]' }}">
                    03. PAGO
                </div>
                <div class="p-2 border {{ $step >= 4 ? 'bg-[#171614] text-white border-[#171614] font-bold' : 'bg-[#F9F8F6] text-[#6B6862] border-[#E2DDD6]' }}">
                    04. IMPRESIÓN
                </div>
                <div class="p-2 border {{ $step >= 5 ? 'bg-[#171614] text-white border-[#171614] font-bold' : 'bg-[#F9F8F6] text-[#6B6862] border-[#E2DDD6]' }}">
                    05. EXPEDICIÓN
                </div>
            </div>
        </div>

        <!-- Presupuestado y Pendiente de Pago Banner -->
        @if($customOrder->isAwaitingPayment())
            <div class="p-6 bg-[#FDF1EA] border-2 border-[#D9531E] space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <span class="font-mono text-xs font-bold uppercase text-[#D9531E]">PRESUPUESTO DISPONIBLE PARA ACEPTACIÓN</span>
                        <h3 class="text-xl font-bold text-[#171614] mt-1">Viabilidad técnica confirmada por el taller</h3>
                        <p class="text-xs text-[#6B6862] mt-1 leading-relaxed">
                            Se ha determinado el tiempo de extrusión, consumo de filamento y preparación de cama. Confirma la orden para reservar máquina.
                        </p>
                    </div>
                    <div class="text-left sm:text-right shrink-0 font-mono">
                        <span class="text-[10px] text-[#6B6862] block uppercase">Importe Total</span>
                        <span class="text-2xl font-bold text-[#D9531E]">{{ number_format($customOrder->total_price, 2, ',', '.') }} €</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#D9531E]/30 flex flex-col sm:flex-row items-center justify-between gap-3 font-mono text-xs">
                    <div class="text-[#6B6862]">
                        Fabricación: <strong class="text-[#171614]">{{ number_format($customOrder->estimated_price, 2, ',', '.') }} €</strong> + Portes: <strong class="text-[#171614]">{{ number_format($customOrder->shipping_cost, 2, ',', '.') }} €</strong>
                    </div>

                    <a href="{{ route('custom_order.pay.form', $customOrder->reference_code) }}" class="w-full sm:w-auto btn-rust text-xs">
                        <span>ABONAR Y CONFIRMAR ENCARGO</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        @elseif($customOrder->payment_status === 'pagado')
            <div class="p-4 bg-white border border-[#171614] font-mono text-xs text-[#171614] flex items-center justify-between">
                <span>[✓] ORDEN ABONADA CORRECTAMENTE EL {{ $customOrder->paid_at ? $customOrder->paid_at->format('d/m/Y H:i') : '' }}. TOTAL: {{ number_format($customOrder->total_price, 2, ',', '.') }} €</span>
                <span class="badge-technical bg-[#171614] text-white">PAGADO</span>
            </div>
        @endif

        <!-- Technical Admin Notes -->
        @if($customOrder->admin_notes)
            <div class="p-5 bg-[#F9F8F6] border border-[#E2DDD6] space-y-1 font-mono text-xs">
                <span class="font-bold text-[#D9531E] uppercase text-[10px]">// DICTAMEN TÉCNICO DEL INGENIERO 3D</span>
                <p class="text-[#171614] leading-relaxed pt-1">{{ $customOrder->admin_notes }}</p>
            </div>
        @endif

        <!-- Tracking Number -->
        @if($customOrder->tracking_number)
            <div class="p-4 bg-[#F9F8F6] border border-[#171614] flex items-center justify-between font-mono text-xs">
                <div>
                    <span class="text-[#6B6862] block text-[10px] uppercase">TRACKING DE MENSAJERÍA</span>
                    <strong class="text-sm text-[#171614]">{{ $customOrder->tracking_number }}</strong>
                </div>
                <span class="text-[#D9531E] font-bold">EN TRÁNSITO</span>
            </div>
        @endif

        <!-- Technical Specifications Grid -->
        <div class="pt-4 border-t border-[#E2DDD6] space-y-4">
            <h3 class="font-mono text-xs font-bold uppercase text-[#171614]">// PARÁMETROS DECLARADOS</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 font-mono text-xs">
                <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                    <span class="text-[#6B6862] block text-[10px]">MATERIAL</span>
                    <strong class="text-[#171614]">{{ $customOrder->material }}</strong>
                </div>
                <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                    <span class="text-[#6B6862] block text-[10px]">COLOR</span>
                    <strong class="text-[#171614]">{{ $customOrder->color }}</strong>
                </div>
                <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                    <span class="text-[#6B6862] block text-[10px]">RELLENO</span>
                    <strong class="text-[#D9531E]">{{ $customOrder->infill_percentage }}%</strong>
                </div>
                <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                    <span class="text-[#6B6862] block text-[10px]">CAPA</span>
                    <strong class="text-[#171614]">{{ $customOrder->layer_height }}</strong>
                </div>
                <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                    <span class="text-[#6B6862] block text-[10px]">COTAS</span>
                    <strong class="text-[#171614]">{{ $customOrder->approx_dimensions ?: 'A convenir' }}</strong>
                </div>
                <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                    <span class="text-[#6B6862] block text-[10px]">FICHERO</span>
                    <strong class="text-[#171614] truncate block">{{ $customOrder->file_original_name ?: 'Sin adjunto' }}</strong>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="pt-4 border-t border-[#E2DDD6]">
            <span class="font-mono text-[10px] uppercase font-bold text-[#6B6862] block mb-1">MEMORIA EXPLICATIVA DEL ENCARGO</span>
            <div class="p-4 bg-[#F9F8F6] border border-[#E2DDD6] font-mono text-xs text-[#171614] leading-relaxed">
                {{ $customOrder->description }}
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center font-mono text-xs">
        <a href="{{ route('profile.show') }}" class="text-[#171614] hover:text-[#D9531E] flex items-center">
            &larr; <span class="ml-1">VOLVER AL PANEL DE USUARIO</span>
        </a>
    </div>
</div>
@endsection
