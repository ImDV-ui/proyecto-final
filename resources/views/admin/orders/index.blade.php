@extends('layouts.admin')

@section('title', 'Pedidos de Tienda - Admin Forge3D')
@section('page_title', 'Gestión de Pedidos de Catálogo')

@section('admin_content')
<div class="space-y-6">
    <!-- Status Filter Pills -->
    <div class="flex flex-wrap items-center gap-2 pb-2">
        <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ !request('status') ? 'bg-cyan-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Todos los Pedidos
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pendiente']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'pendiente' ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Pendientes
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'en_preparacion']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'en_preparacion' ? 'bg-cyan-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            En Preparación
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'en_impresion']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'en_impresion' ? 'bg-indigo-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            En Impresión 3D
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'enviado']) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === 'enviado' ? 'bg-teal-500 text-slate-950 font-bold' : 'bg-slate-900 text-slate-400 hover:text-white border border-slate-800' }} transition">
            Enviados
        </a>
    </div>

    <!-- Table -->
    <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-900/80 text-slate-400 border-b border-slate-800 font-mono text-[10px] uppercase">
                        <th class="py-3 px-4">Pedido</th>
                        <th class="py-3 px-4">Cliente</th>
                        <th class="py-3 px-4">Fecha</th>
                        <th class="py-3 px-4">Artículos</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Pago</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($orders as $ord)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="py-3 px-4 font-mono font-bold text-cyan-400">{{ $ord->order_number }}</td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-white">{{ $ord->customer_name }}</div>
                                <div class="text-[10px] text-slate-500">{{ $ord->customer_email }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-400">{{ $ord->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4 text-slate-300 font-mono">{{ $ord->items->count() }} artículo(s)</td>
                            <td class="py-3 px-4 font-mono font-bold text-white">{{ $ord->formatted_total }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $ord->payment_status === 'paid' ? 'bg-emerald-950 text-emerald-400' : 'bg-amber-950 text-amber-400' }}">
                                    {{ $ord->payment_status }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                    @if($ord->status === 'pendiente') bg-amber-950 text-amber-400 border border-amber-500/30
                                    @elseif($ord->status === 'en_preparacion') bg-cyan-950 text-cyan-300 border border-cyan-500/30
                                    @elseif($ord->status === 'en_impresion') bg-indigo-950 text-indigo-400 border border-indigo-500/30
                                    @elseif($ord->status === 'enviado' || $ord->status === 'entregado') bg-teal-950 text-teal-300 border border-teal-500/30
                                    @else bg-rose-950 text-rose-400 border border-rose-500/30 @endif">
                                    {{ $ord->status_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="text-xs font-semibold text-cyan-400 hover:underline">Ver / Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-500 text-xs">No hay pedidos registrados en este estado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-800">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
