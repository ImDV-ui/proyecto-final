@extends('layouts.app')

@section('title', 'Abonar Encargo ' . $customOrder->reference_code . ' - Forge3D')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-slate-400 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-white">Inicio</a>
        <span>/</span>
        <a href="{{ route('profile.show') }}" class="hover:text-white">Mi Perfil</a>
        <span>/</span>
        <a href="{{ route('custom_order.show', $customOrder->reference_code) }}" class="hover:text-white">{{ $customOrder->reference_code }}</a>
        <span>/</span>
        <span class="text-cyan-400 font-semibold">Abonar</span>
    </nav>

    <div class="mb-4">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white font-heading">Abonar Encargo Personalizado</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Completa el pago simulado para que nuestros técnicos arranquen la impresión de tu pieza.</p>
    </div>

    <!-- Summary Box -->
    <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <div>
                <span class="text-[10px] text-slate-400 font-mono uppercase">Ref: {{ $customOrder->reference_code }}</span>
                <h3 class="text-base font-bold text-white font-heading">{{ $customOrder->title }}</h3>
            </div>
            <span class="px-2.5 py-1 rounded-md text-[10px] font-bold bg-cyan-950 text-cyan-400 border border-cyan-500/30">
                {{ $customOrder->material }}
            </span>
        </div>

        <div class="space-y-2 text-xs">
            <div class="flex justify-between text-slate-400">
                <span>Presupuesto de Fabricación Asignado:</span>
                <span class="text-white font-semibold">{{ number_format($customOrder->estimated_price, 2, ',', '.') }} €</span>
            </div>
            <div class="flex justify-between text-slate-400">
                <span>Gastos de Envío con Seguro GLS:</span>
                <span class="text-white font-semibold">{{ number_format($customOrder->shipping_cost, 2, ',', '.') }} €</span>
            </div>
            <div class="flex justify-between text-slate-400">
                <span>IVA (21% incluido):</span>
                <span>{{ number_format($customOrder->total_price * 0.21 / 1.21, 2, ',', '.') }} €</span>
            </div>

            <div class="pt-3 border-t border-slate-800 flex justify-between items-baseline">
                <span class="text-sm font-bold text-white font-heading">Total a Abonar:</span>
                <span class="text-2xl font-extrabold text-cyan-400 font-heading">{{ number_format($customOrder->total_price, 2, ',', '.') }} €</span>
            </div>
        </div>
    </div>

    <!-- Payment Simulator Form -->
    <form action="{{ route('custom_order.pay.process', $customOrder->reference_code) }}" method="POST" class="glass-panel rounded-2xl p-6 sm:p-8 border border-slate-800 space-y-6">
        @csrf
        <div class="flex items-center justify-between pb-3 border-b border-slate-800">
            <h2 class="text-base font-bold text-white font-heading">Método de Pago Simulado</h2>
            <span class="text-[10px] text-emerald-400 font-mono px-2 py-0.5 rounded bg-emerald-950/80 border border-emerald-500/30">SSL Seguro</span>
        </div>

        <div class="space-y-3">
            <!-- Card -->
            <label class="block p-4 rounded-xl border border-slate-700/80 bg-slate-900/60 hover:border-cyan-500/50 cursor-pointer transition">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <input type="radio" name="payment_method" value="tarjeta_simulada" checked class="text-cyan-500 focus:ring-cyan-500" onchange="togglePayOptions('card')">
                        <span class="text-sm font-bold text-white">Tarjeta de Crédito / Débito (Simulada)</span>
                    </div>
                    <span class="text-xs text-slate-400 font-mono">VISA / MC</span>
                </div>

                <div id="pay-card-section" class="mt-4 pt-4 border-t border-slate-800 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] text-slate-400">Prueba con datos autocompletados:</span>
                        <button type="button" onclick="fillTestPayCard()" class="text-[11px] font-bold text-cyan-400 hover:text-cyan-300 underline">
                            ⚡ Rellenar Tarjeta Demo
                        </button>
                    </div>

                    <div>
                        <label class="block text-[11px] text-slate-400 mb-1">Número de tarjeta ficticio</label>
                        <input type="text" id="demo_pay_number" value="4532 9901 8841 2309" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs font-mono text-cyan-300 focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Caducidad</label>
                            <input type="text" id="demo_pay_exp" value="10/28" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-cyan-500">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">CVC</label>
                            <input type="text" id="demo_pay_cvc" value="621" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-cyan-500">
                        </div>
                    </div>
                </div>
            </label>

            <!-- Bizum -->
            <label class="block p-4 rounded-xl border border-slate-700/80 bg-slate-900/60 hover:border-cyan-500/50 cursor-pointer transition">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <input type="radio" name="payment_method" value="bizum_simulado" class="text-cyan-500 focus:ring-cyan-500" onchange="togglePayOptions('bizum')">
                        <span class="text-sm font-bold text-white">Bizum Simulado</span>
                    </div>
                    <span class="text-xs text-cyan-400 font-bold">Inmediato</span>
                </div>
                <div id="pay-bizum-section" class="hidden mt-3 pt-3 border-t border-slate-800 text-xs text-slate-400">
                    Se validará la autorización de pago en el número {{ $customOrder->shipping_phone }}.
                </div>
            </label>
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center space-x-2 py-4 px-6 rounded-xl text-sm font-bold text-slate-950 bg-gradient-to-r from-cyan-400 to-teal-400 hover:from-cyan-300 hover:to-teal-300 shadow-xl shadow-cyan-500/25 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span>Confirmar y Abonar Encargo ({{ number_format($customOrder->total_price, 2, ',', '.') }} €)</span>
        </button>

        <p class="text-center text-[10px] text-slate-500">
            Al confirmar, el estado pasará de inmediato a "Aceptado y Pagado" y entrará a la cola de impresión de nuestro taller.
        </p>
    </form>
</div>

@push('scripts')
<script>
    function togglePayOptions(type) {
        document.getElementById('pay-card-section').classList.toggle('hidden', type !== 'card');
        document.getElementById('pay-bizum-section').classList.toggle('hidden', type !== 'bizum');
    }

    function fillTestPayCard() {
        document.getElementById('demo_pay_number').value = '4532 7701 4412 9081';
        document.getElementById('demo_pay_exp').value = '09/29';
        document.getElementById('demo_pay_cvc').value = '733';
    }
</script>
@endpush
@endsection
