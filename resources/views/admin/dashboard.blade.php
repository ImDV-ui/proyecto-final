@extends('layouts.admin')

@section('title', 'Taller Admin — Control de Fabricación | FORGE 3D')
@section('page_title', 'Panel General de Taller')

@section('admin_content')
<div class="space-y-8 font-mono">
    <!-- Top Welcome Editorial Banner -->
    <div class="p-6 bg-white border border-[#171614] flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[10px] text-[#D9531E] font-bold uppercase tracking-wider block">// SESIÓN OPERATIVA</span>
            <h2 class="text-2xl font-bold text-[#171614] font-sans tracking-tight">Taller Central · {{ auth()->user()->name }}</h2>
            <p class="text-xs text-[#6B6862] font-sans mt-1">Supervisión de parque de impresoras, stock de filamentos/resinas y valoración de pedidos.</p>
        </div>
        <div class="flex items-center space-x-3 text-xs">
            <a href="{{ route('admin.products.create') }}" class="btn-rust text-xs">
                <span>+ NUEVA REFERENCIA</span>
            </a>
            <a href="{{ route('admin.custom_orders.index') }}" class="btn-outline-technical text-xs">
                <span>VALORAR ENCARGOS 3D</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards Grid Editorial -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Revenue -->
        <div class="p-5 bg-white border border-[#E2DDD6] space-y-1">
            <span class="text-[10px] font-bold text-[#6B6862] uppercase block">FACTURACIÓN SIMULADA</span>
            <div class="text-2xl font-bold text-[#171614]">{{ number_format($totalRevenue, 2, ',', '.') }} €</div>
            <span class="text-[10px] text-[#6B6862] block">Tienda + Encargos liquidados</span>
        </div>

        <!-- Custom Orders Pending -->
        <div class="p-5 border space-y-1 {{ $pendingCustomOrders > 0 ? 'bg-[#FDF1EA] border-[#D9531E]' : 'bg-white border-[#E2DDD6]' }}">
            <span class="text-[10px] font-bold {{ $pendingCustomOrders > 0 ? 'text-[#D9531E]' : 'text-[#6B6862]' }} uppercase block">ENCARGOS POR COTIZAR</span>
            <div class="text-2xl font-bold {{ $pendingCustomOrders > 0 ? 'text-[#D9531E]' : 'text-[#171614]' }}">{{ $pendingCustomOrders }}</div>
            <a href="{{ route('admin.custom_orders.index', ['status' => 'solicitud_recibida']) }}" class="text-[10px] text-[#171614] font-bold hover:underline block">Revisar solicitudes &rarr;</a>
        </div>

        <!-- Orders -->
        <div class="p-5 bg-white border border-[#E2DDD6] space-y-1">
            <span class="text-[10px] font-bold text-[#6B6862] uppercase block">PEDIDOS DE CATÁLOGO</span>
            <div class="text-2xl font-bold text-[#171614]">{{ $totalOrders }}</div>
            <a href="{{ route('admin.orders.index') }}" class="text-[10px] text-[#D9531E] font-bold hover:underline block">Ver albaranes &rarr;</a>
        </div>

        <!-- Low Stock -->
        <div class="p-5 border space-y-1 {{ $lowStockProducts > 0 ? 'bg-[#FDF1EA] border-[#171614]' : 'bg-white border-[#E2DDD6]' }}">
            <span class="text-[10px] font-bold text-[#6B6862] uppercase block">STOCK CRÍTICO (≤ 5)</span>
            <div class="text-2xl font-bold {{ $lowStockProducts > 0 ? 'text-[#D9531E]' : 'text-[#171614]' }}">{{ $lowStockProducts }}</div>
            <span class="text-[10px] text-[#6B6862] block">Precisan reposición de cama</span>
        </div>
    </div>

    <!-- Two Columns: Pending Custom Orders & Low Stock Replenishment -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <!-- Recent Custom 3D Orders -->
        <div class="bg-white border border-[#171614] p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                <span class="text-xs font-bold text-[#171614] uppercase">// PETICIONES DE ENCARGO RECIENTES</span>
                <a href="{{ route('admin.custom_orders.index') }}" class="text-[11px] text-[#D9531E] hover:underline">VER TODAS</a>
            </div>

            @if($recentCustomOrders->isEmpty())
                <p class="text-xs text-[#6B6862] py-4 text-center">[No hay encargos 3D registrados]</p>
            @else
                <div class="divide-y divide-[#E2DDD6]">
                    @foreach($recentCustomOrders as $rco)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div class="space-y-0.5">
                                <div class="flex items-center space-x-2">
                                    <span class="font-bold text-[#171614]">{{ $rco->reference_code }}</span>
                                    <span class="text-[10px] text-[#6B6862]">{{ $rco->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="font-bold text-[#171614] font-sans truncate max-w-xs">{{ $rco->title }}</div>
                                <div class="text-[11px] text-[#6B6862] font-sans">Cliente: {{ $rco->user->name }} · {{ $rco->material }}</div>
                            </div>

                            <div class="text-right">
                                <span class="badge-technical block mb-1.5 
                                    @if($rco->status === 'solicitud_recibida') bg-[#FDF1EA] text-[#D9531E] border-[#D9531E]
                                    @elseif($rco->status === 'presupuestado') bg-white text-[#171614] border-[#171614]
                                    @elseif($rco->status === 'aceptado_pagado') bg-[#171614] text-white
                                    @else bg-[#F9F8F6] text-[#6B6862] @endif">
                                    {{ $rco->status_label }}
                                </span>
                                <a href="{{ route('admin.custom_orders.show', $rco->id) }}" class="text-[11px] text-[#D9531E] font-bold hover:underline">Cotizar &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Low Stock Fast Adjuster -->
        <div class="bg-white border border-[#171614] p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                <span class="text-xs font-bold text-[#171614] uppercase">// AJUSTE RÁPIDO DE INVENTARIO (≤ 5)</span>
                <a href="{{ route('admin.products.index') }}" class="text-[11px] text-[#171614] hover:underline">CATÁLOGO COMPLETO</a>
            </div>

            @if($lowStockList->isEmpty())
                <div class="p-6 text-center text-xs text-[#6B6862]">
                    <span class="text-[#171614] font-bold block mb-1">[✓] NIVELES ÓPTIMOS</span>
                    <p class="text-[11px]">Todas las piezas cuentan con stock suficiente para despacho.</p>
                </div>
            @else
                <div class="divide-y divide-[#E2DDD6]">
                    @foreach($lowStockList as $prod)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-9 h-9 object-cover bg-[#F2EFEB] border border-[#E2DDD6]">
                                <div>
                                    <div class="font-bold text-[#171614] font-sans truncate max-w-[180px]">{{ $prod->name }}</div>
                                    <div class="text-[11px] text-[#6B6862]">{{ $prod->material }} · {{ $prod->formatted_price }}</div>
                                </div>
                            </div>

                            <!-- Fast Stock Update Form -->
                            <form action="{{ route('admin.products.stock', $prod->id) }}" method="POST" class="flex items-center space-x-1.5">
                                @csrf
                                <input type="number" name="stock" value="{{ $prod->stock }}" min="0" class="w-14 bg-[#F9F8F6] border border-[#171614] px-2 py-1 text-xs text-center font-bold text-[#171614] focus:outline-none">
                                <button type="submit" class="px-2.5 py-1 bg-[#171614] hover:bg-[#D9531E] text-white text-xs font-bold uppercase transition">
                                    OK
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Store Orders Table -->
    <div class="bg-white border border-[#171614] p-6 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
            <span class="text-xs font-bold text-[#171614] uppercase">// PEDIDOS RECIENTES DE TIENDA</span>
            <a href="{{ route('admin.orders.index') }}" class="text-[11px] text-[#D9531E] hover:underline">REGISTRO COMPLETO</a>
        </div>

        @if($recentOrders->isEmpty())
            <p class="text-xs text-[#6B6862] py-4 text-center">[No hay pedidos registrados]</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-[#6B6862] border-b border-[#171614] text-[10px] uppercase">
                            <th class="py-2.5 px-3">ORDEN</th>
                            <th class="py-2.5 px-3">CLIENTE</th>
                            <th class="py-2.5 px-3">FECHA</th>
                            <th class="py-2.5 px-3">TOTAL</th>
                            <th class="py-2.5 px-3">PAGO</th>
                            <th class="py-2.5 px-3">ESTADO</th>
                            <th class="py-2.5 px-3 text-right">GESTIÓN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2DDD6]">
                        @foreach($recentOrders as $ro)
                            <tr class="hover:bg-[#F9F8F6] transition">
                                <td class="py-3 px-3 font-bold text-[#171614]">{{ $ro->order_number }}</td>
                                <td class="py-3 px-3 text-[#171614] font-sans font-medium">{{ $ro->customer_name }}</td>
                                <td class="py-3 px-3 text-[#6B6862]">{{ $ro->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3 px-3 font-bold text-[#171614]">{{ $ro->formatted_total }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge-technical {{ $ro->payment_status === 'paid' ? 'bg-[#171614] text-white' : 'badge-rust' }}">
                                        {{ strtoupper($ro->payment_status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge-technical">
                                        {{ strtoupper($ro->status_label) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <a href="{{ route('admin.orders.show', $ro->id) }}" class="text-xs font-bold text-[#D9531E] hover:underline">VER ALBARÁN &rarr;</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
