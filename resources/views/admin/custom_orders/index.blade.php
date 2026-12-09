@extends('layouts.admin')

@section('title', 'Encargos 3D a Medida - Admin Forge3D')
@section('page_title', 'Encargos 3D y Valoración de Presupuestos')

@section('admin_content')
<div class="space-y-6">
    <!-- Status Filter Pills -->
    <div class="flex flex-wrap items-center gap-2 pb-2">
        <a href="{{ route('admin.custom_orders.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ !request('status') ? 'bg-cyan-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Todos los Encargos
        </a>
        <a href="{{ route('admin.custom_orders.index', ['status' => 'solicitud_recibida']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'solicitud_recibida' ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Pendientes de Valorar
        </a>
        <a href="{{ route('admin.custom_orders.index', ['status' => 'presupuestado']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'presupuestado' ? 'bg-cyan-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Presupuestados (Esperando Pago)
        </a>
        <a href="{{ route('admin.custom_orders.index', ['status' => 'aceptado_pagado']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'aceptado_pagado' ? 'bg-emerald-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Aceptados y Pagados
        </a>
        <a href="{{ route('admin.custom_orders.index', ['status' => 'en_impresion']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'en_impresion' ? 'bg-indigo-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            En Impresión 3D
        </a>
        <a href="{{ route('admin.custom_orders.index', ['status' => 'enviado']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'enviado' ? 'bg-teal-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Enviados
        </a>
    </div>

    <!-- Table -->
    <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-900/80 text-slate-400 border-b border-slate-800 font-mono text-[10px] uppercase">
                        <th class="py-3 px-4">Referencia</th>
                        <th class="py-3 px-4">Cliente</th>
                        <th class="py-3 px-4">Proyecto / Pieza</th>
                        <th class="py-3 px-4">Material & Infill</th>
                        <th class="py-3 px-4">Presupuesto</th>
                        <th class="py-3 px-4">Pago</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($customOrders as $co)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="py-3 px-4 font-mono font-bold text-cyan-400">{{ $co->reference_code }}</td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-white">{{ $co->user->name }}</div>
                                <div class="text-[10px] text-slate-500">{{ $co->user->email }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-white max-w-xs truncate">{{ $co->title }}</div>
                                <div class="text-[10px] text-slate-500">{{ $co->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono text-slate-300">{{ $co->material }}</span>
                                <span class="text-[10px] text-slate-500 block">{{ $co->infill_percentage }}% infill</span>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold">
                                @if($co->total_price)
                                    <span class="text-white">{{ number_format($co->total_price, 2, ',', '.') }} €</span>
                                @else
                                    <span class="text-amber-400 text-[10px] uppercase">Sin Presupuestar</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $co->payment_status === 'pagado' ? 'bg-emerald-950 text-emerald-400 border border-emerald-500/30' : 'bg-slate-900 text-slate-400 border border-slate-700' }}">
                                    {{ $co->payment_status }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                    @if($co->status === 'solicitud_recibida') bg-amber-950 text-amber-400 border border-amber-500/30
                                    @elseif($co->status === 'presupuestado') bg-cyan-950 text-cyan-300 border border-cyan-500/40
                                    @elseif($co->status === 'aceptado_pagado') bg-emerald-950 text-emerald-400 border border-emerald-500/30
                                    @elseif($co->status === 'en_impresion') bg-indigo-950 text-indigo-400 border border-indigo-500/30
                                    @elseif($co->status === 'enviado' || $co->status === 'entregado') bg-teal-950 text-teal-300 border border-teal-500/30
                                    @else bg-rose-950 text-rose-400 border border-rose-500/30 @endif">
                                    {{ $co->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.custom_orders.show', $co->id) }}" class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-cyan-500/10 hover:bg-cyan-500/20 text-cyan-400 font-semibold border border-cyan-500/30 transition">
                                    <span>Valorar</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-500 text-xs">No hay encargos en este estado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-800">
            {{ $customOrders->links() }}
        </div>
    </div>
</div>
@endsection
