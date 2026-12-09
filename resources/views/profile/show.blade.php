@extends('layouts.app')

@section('title', 'Mi Perfil - Forge3D')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-900">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-cyan-400 via-sky-500 to-indigo-600 p-0.5 shadow-lg shadow-cyan-500/20">
                <div class="w-full h-full bg-slate-950 rounded-[14px] flex items-center justify-center text-xl font-bold font-heading text-white">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white font-heading">{{ $user->name }}</h1>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mt-0.5">
                    <span>{{ $user->email }}</span>
                    <span>•</span>
                    <span class="text-emerald-400 font-mono">RGPD Consentido: {{ $user->rgpd_accepted_at ? $user->rgpd_accepted_at->format('d/m/Y') : 'Sí' }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center space-x-3">
            <a href="{{ route('custom_order.create') }}" class="px-4 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 text-xs font-bold transition shadow-md shadow-cyan-500/20">
                + Nuevo Encargo 3D
            </a>
            @if($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold transition">
                    Panel Admin
                </a>
            @endif
        </div>
    </div>

    <!-- Banner de Avisos de Presupuesto Listo -->
    @if($pendingQuotesCount > 0)
        <div class="rounded-2xl p-5 bg-gradient-to-r from-cyan-950 via-slate-900 to-indigo-950 border-2 border-cyan-500/40 glow-cyan flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <span class="w-3 h-3 rounded-full bg-cyan-400 animate-ping"></span>
                <div>
                    <h3 class="text-sm font-bold text-white font-heading">¡Tienes {{ $pendingQuotesCount }} encargo(s) presupuestado(s) pendiente(s) de abono!</h3>
                    <p class="text-xs text-slate-300">Nuestro equipo técnico ha valorado la viabilidad y asignado un precio. Puedes revisarlo y pagarlo a continuación.</p>
                </div>
            </div>
            <a href="#encargos-section" class="px-5 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 text-xs font-bold shrink-0 transition">
                Ver Presupuestos &rarr;
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Main: Orders & Custom Orders Lists -->
        <div class="lg:col-span-8 space-y-10">
            <!-- SECCIÓN 1: Mis Encargos 3D Personalizados -->
            <section id="encargos-section" class="glass-panel rounded-2xl p-6 sm:p-8 border border-slate-800 space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span>
                        <h2 class="text-lg font-bold text-white font-heading">Mis Encargos 3D Personalizados ({{ count($customOrders) }})</h2>
                    </div>
                    <a href="{{ route('custom_order.create') }}" class="text-xs text-cyan-400 hover:underline font-semibold">+ Solicitar nuevo</a>
                </div>

                @if($customOrders->isEmpty())
                    <div class="text-center py-8 text-xs text-slate-400">
                        <p>No tienes ningún encargo 3D personalizado solicitado aún.</p>
                        <a href="{{ route('custom_order.create') }}" class="mt-3 inline-block px-4 py-2 rounded-xl bg-slate-900 border border-slate-700 text-cyan-400 hover:text-white transition">
                            Solicitar mi primer presupuesto 3D &rarr;
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($customOrders as $co)
                            <div class="glass-card rounded-xl p-5 border {{ $co->isAwaitingPayment() ? 'border-cyan-500/50 glow-cyan' : 'border-slate-800' }} space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div class="space-y-0.5">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs font-mono font-bold text-cyan-400">{{ $co->reference_code }}</span>
                                            <span class="text-[10px] text-slate-500">• {{ $co->created_at->format('d/m/Y') }}</span>
                                        </div>
                                        <h3 class="text-sm font-bold text-white font-heading">{{ $co->title }}</h3>
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                            @if($co->status === 'solicitud_recibida') bg-amber-950/80 text-amber-400 border border-amber-500/30
                                            @elseif($co->status === 'presupuestado') bg-cyan-950/80 text-cyan-300 border border-cyan-500/40 animate-pulse
                                            @elseif($co->status === 'aceptado_pagado') bg-emerald-950/80 text-emerald-400 border border-emerald-500/30
                                            @elseif($co->status === 'en_impresion') bg-indigo-950/80 text-indigo-400 border border-indigo-500/30
                                            @elseif($co->status === 'enviado' || $co->status === 'entregado') bg-teal-950/80 text-teal-300 border border-teal-500/30
                                            @else bg-rose-950/80 text-rose-400 border border-rose-500/30 @endif">
                                            {{ $co->status_label }}
                                        </span>
                                    </div>
                                </div>

                                <div class="text-xs text-slate-400 flex flex-wrap gap-x-4 gap-y-1">
                                    <span>Material: <strong class="text-slate-300">{{ $co->material }}</strong></span>
                                    <span>Color: <strong class="text-slate-300">{{ $co->color }}</strong></span>
                                    <span>Infill: <strong class="text-slate-300">{{ $co->infill_percentage }}%</strong></span>
                                    @if($co->estimated_price)
                                        <span>Presupuesto: <strong class="text-cyan-400 font-mono">{{ number_format($co->total_price, 2, ',', '.') }} €</strong></span>
                                    @endif
                                </div>

                                @if($co->admin_notes)
                                    <div class="p-2.5 rounded-lg bg-slate-900/80 border border-slate-800 text-[11px] text-slate-300">
                                        <span class="text-cyan-400 font-bold block text-[10px] uppercase font-mono">Nota del Administrador:</span>
                                        {{ $co->admin_notes }}
                                    </div>
                                @endif

                                <div class="pt-3 border-t border-slate-800/80 flex items-center justify-between">
                                    <a href="{{ route('custom_order.show', $co->reference_code) }}" class="text-xs font-semibold text-cyan-400 hover:underline flex items-center">
                                        <span>Seguimiento y detalles</span> &rarr;
                                    </a>

                                    @if($co->isAwaitingPayment())
                                        <a href="{{ route('custom_order.pay.form', $co->reference_code) }}" class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-950 bg-gradient-to-r from-cyan-400 to-teal-400 hover:from-cyan-300 hover:to-teal-300 shadow-md shadow-cyan-500/20 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            <span>Abonar Encargo ({{ number_format($co->total_price, 2, ',', '.') }} €)</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- SECCIÓN 2: Mis Pedidos de Catálogo -->
            <section class="glass-panel rounded-2xl p-6 sm:p-8 border border-slate-800 space-y-6">
                <div class="flex items-center space-x-2 pb-4 border-b border-slate-800">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                    <h2 class="text-lg font-bold text-white font-heading">Mis Pedidos de Catálogo ({{ count($orders) }})</h2>
                </div>

                @if($orders->isEmpty())
                    <div class="text-center py-8 text-xs text-slate-400">
                        <p>Aún no has realizado ningún pedido de productos estándar.</p>
                        <a href="{{ route('catalog.index') }}" class="mt-3 inline-block px-4 py-2 rounded-xl bg-slate-900 border border-slate-700 text-cyan-400 hover:text-white transition">
                            Explorar catálogo de piezas &rarr;
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($orders as $ord)
                            <div class="glass-card rounded-xl p-5 border border-slate-800 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs font-mono font-bold text-white">{{ $ord->order_number }}</span>
                                            <span class="text-[10px] text-slate-500">• {{ $ord->created_at->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="text-xs text-slate-400 mt-1">
                                            {{ $ord->items->count() }} producto(s) • Total: <strong class="text-white">{{ $ord->formatted_total }}</strong>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-2">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-950 text-emerald-400 border border-emerald-500/30">
                                            {{ $ord->status_label }}
                                        </span>
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-slate-800/80 flex items-center justify-between text-xs">
                                    <span class="text-slate-400 font-mono text-[11px]">Tracking: {{ $ord->tracking_number }}</span>
                                    <a href="{{ route('order.show', $ord->order_number) }}" class="text-cyan-400 hover:underline font-semibold">
                                        Ver comprobante &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <!-- Sidebar: Profile, Password & Delete Account -->
        <div class="lg:col-span-4 space-y-8">
            <!-- 1. Actualizar Datos Personales -->
            <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-4">
                <h3 class="text-sm font-bold text-white font-heading pb-3 border-b border-slate-800">Datos Personales y Envío</h3>
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-xs text-slate-300 mb-1">Nombre</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div>
                        <label for="email" class="block text-xs text-slate-300 mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs text-slate-300 mb-1">Teléfono</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div>
                        <label for="address" class="block text-xs text-slate-300 mb-1">Dirección Habitual</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $user->address) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="city" class="block text-xs text-slate-300 mb-1">Ciudad</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                        </div>
                        <div>
                            <label for="postal_code" class="block text-xs text-slate-300 mb-1">C.P.</label>
                            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs transition">
                        Guardar Cambios
                    </button>
                </form>
            </div>

            <!-- 2. Actualizar Contraseña -->
            <div class="glass-panel rounded-2xl p-6 border border-slate-800 space-y-4">
                <h3 class="text-sm font-bold text-white font-heading pb-3 border-b border-slate-800">Cambiar Contraseña</h3>
                <form action="{{ route('profile.password') }}" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-xs text-slate-300 mb-1">Contraseña Actual</label>
                        <input type="password" id="current_password" name="current_password" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                        @error('current_password') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs text-slate-300 mb-1">Nueva Contraseña</label>
                        <input type="password" id="password" name="password" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                        @error('password') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs text-slate-300 mb-1">Confirmar Nueva Contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs transition border border-slate-700">
                        Actualizar Contraseña
                    </button>
                </form>
            </div>

            <!-- 3. Zona Peligrosa: Eliminar Cuenta (RGPD) -->
            <div class="glass-panel rounded-2xl p-6 border border-rose-900/50 bg-rose-950/20 space-y-4">
                <h3 class="text-sm font-bold text-rose-400 font-heading pb-3 border-b border-rose-900/40">Eliminar Cuenta (RGPD)</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    De conformidad con el Reglamento General de Protección de Datos (RGPD), puedes ejercer tu derecho al olvido y borrar permanentemente tu cuenta.
                </p>

                <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('¿Estás absolutamente seguro de que deseas eliminar tu cuenta permanentemente? Esta acción es irreversible.');" class="space-y-3">
                    @csrf
                    @method('DELETE')

                    <div>
                        <label for="confirm_password" class="block text-xs text-slate-300 mb-1">Introduce tu contraseña para confirmar:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required placeholder="Tu contraseña actual" class="w-full bg-slate-950 border border-rose-900/60 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-rose-500">
                        @error('confirm_password') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs transition">
                        Borrar Definitivamente Mi Cuenta
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
