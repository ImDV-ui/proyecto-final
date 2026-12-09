@extends('layouts.app')

@section('title', 'Cesta de la Compra — FORGE 3D')
@section('meta_description', 'Revisión técnica de artículos y piezas de catálogo seleccionadas.')

@section('content')
<div class="border-b border-[#E2DDD6] bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center space-x-2 font-mono text-xs text-[#6B6862]">
            <a href="{{ route('home') }}" class="hover:text-[#171614]">INICIO</a>
            <span>/</span>
            <span class="text-[#D9531E] font-bold">CESTA DE LA COMPRA</span>
        </div>
        <h1 class="text-3xl font-bold text-[#171614] tracking-tight mt-2">Revisión de Pedido</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if(empty($cart))
        <div class="bg-white border border-[#171614] p-16 text-center max-w-lg mx-auto space-y-4">
            <span class="font-mono text-xs text-[#D9531E] font-bold block">[CESTA VACÍA]</span>
            <h2 class="text-xl font-bold text-[#171614]">No hay piezas seleccionadas</h2>
            <p class="text-xs text-[#6B6862]">No tienes artículos en tu orden de compra actual.</p>
            <div class="pt-4 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('catalog.index') }}" class="btn-rust text-xs font-mono">
                    VER CATÁLOGO EN STOCK
                </a>
                <a href="{{ route('custom_order.create') }}" class="btn-outline-technical text-xs font-mono">
                    SOLICITAR PIEZA 3D
                </a>
            </div>
        </div>
    @else
        <!-- Shipping Status Banner -->
        <div class="mb-8 bg-white border border-[#E2DDD6] p-4 flex flex-col sm:flex-row items-center justify-between gap-3 font-mono text-xs">
            <div>
                @if($amountToFreeShipping > 0)
                    <span class="text-[#171614]">Faltan <strong class="text-[#D9531E]">{{ number_format($amountToFreeShipping, 2, ',', '.') }} €</strong> para <strong class="text-[#171614]">ENVÍO GRATUITO</strong> (Umbral 50€).</span>
                @else
                    <span class="text-[#171614] font-bold">[✓] UMBRAL SUPERADO: ENVÍO GRATIS APLICADO</span>
                @endif
            </div>
            <span class="text-[#6B6862] text-[11px]">COSTE BASE ENVÍO: 4,95 €</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Items Table -->
            <div class="lg:col-span-8 bg-white border border-[#171614] p-6 space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                    <span class="font-mono text-xs font-bold text-[#171614] uppercase">// LÍNEAS DE ARTÍCULO ({{ count($cart) }})</span>
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('¿Seguro que deseas vaciar la cesta?');">
                        @csrf
                        <button type="submit" class="font-mono text-xs text-[#D9531E] hover:underline">VACIAR CESTA</button>
                    </form>
                </div>

                <div class="divide-y divide-[#E2DDD6]">
                    @foreach($cart as $itemKey => $item)
                        <div class="py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <!-- Image & Details -->
                            <div class="flex items-center space-x-4 w-full sm:w-auto">
                                <a href="{{ route('catalog.show', $item['slug']) }}" class="w-16 h-16 bg-[#F2EFEB] border border-[#E2DDD6] overflow-hidden shrink-0 block">
                                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                </a>
                                <div>
                                    <h3 class="text-sm font-bold text-[#171614] hover:text-[#D9531E] transition">
                                        <a href="{{ route('catalog.show', $item['slug']) }}">{{ $item['name'] }}</a>
                                    </h3>
                                    <div class="flex flex-wrap gap-3 font-mono text-xs text-[#6B6862] mt-1">
                                        <span>COLOR: <strong class="text-[#171614]">{{ $item['color'] }}</strong></span>
                                        <span>MATERIAL: <strong class="text-[#D9531E]">{{ $item['material'] }}</strong></span>
                                    </div>
                                    <div class="font-mono text-xs text-[#6B6862] mt-1 sm:hidden">
                                        Unitario: {{ number_format($item['price'], 2, ',', '.') }} €
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Adjust & Subtotal -->
                            <div class="flex items-center justify-between sm:justify-end space-x-6 w-full sm:w-auto">
                                <div class="hidden sm:block text-right font-mono text-xs">
                                    <span class="text-[#6B6862] block text-[10px]">PVP UNIT.</span>
                                    <span class="font-bold text-[#171614]">{{ number_format($item['price'], 2, ',', '.') }} €</span>
                                </div>

                                <!-- Quantity Form -->
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-[#171614] bg-white font-mono text-xs">
                                    @csrf
                                    <input type="hidden" name="item_key" value="{{ $itemKey }}">
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" @if($item['quantity'] <= 1) disabled @endif class="px-2.5 py-1 text-[#171614] hover:bg-[#F9F8F6] font-bold transition disabled:opacity-30">-</button>
                                    <span class="px-3 py-1 font-bold text-[#171614]">{{ $item['quantity'] }}</span>
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" @if($item['quantity'] >= $item['stock']) disabled @endif class="px-2.5 py-1 text-[#171614] hover:bg-[#F9F8F6] font-bold transition disabled:opacity-30">+</button>
                                </form>

                                <div class="text-right min-w-[80px] font-mono">
                                    <span class="text-[#6B6862] block text-[10px] sm:hidden">LÍNEA</span>
                                    <span class="text-sm font-bold text-[#171614]">{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} €</span>
                                </div>

                                <!-- Delete button -->
                                <form action="{{ route('cart.remove') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="item_key" value="{{ $itemKey }}">
                                    <button type="submit" class="p-1.5 text-[#6B6862] hover:text-[#D9531E] transition" title="Eliminar artículo">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-[#E2DDD6] flex justify-between items-center font-mono text-xs">
                    <a href="{{ route('catalog.index') }}" class="text-[#171614] hover:text-[#D9531E] flex items-center">
                        &larr; <span class="ml-1">AÑADIR MÁS PIEZAS</span>
                    </a>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="lg:col-span-4 bg-white border border-[#171614] p-6 space-y-6">
                <div class="font-mono text-xs font-bold text-[#171614] uppercase pb-3 border-b border-[#171614]">
                    // RESUMEN ECONÓMICO
                </div>

                <div class="space-y-3 font-mono text-xs">
                    <div class="flex justify-between text-[#6B6862]">
                        <span>BASE IMPONIBLE:</span>
                        <span class="text-[#171614] font-semibold">{{ number_format($subtotal / 1.21, 2, ',', '.') }} €</span>
                    </div>
                    <div class="flex justify-between text-[#6B6862]">
                        <span>IVA (21%):</span>
                        <span class="text-[#171614] font-semibold">{{ number_format($subtotal - ($subtotal / 1.21), 2, ',', '.') }} €</span>
                    </div>
                    <div class="flex justify-between text-[#6B6862]">
                        <span>PORTES DE ENVÍO:</span>
                        @if($shippingCost == 0)
                            <span class="text-[#D9531E] font-bold uppercase">0,00 € (GRATIS)</span>
                        @else
                            <span class="text-[#171614] font-semibold">{{ number_format($shippingCost, 2, ',', '.') }} €</span>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-[#171614] flex justify-between items-baseline">
                        <span class="text-sm font-bold text-[#171614]">TOTAL A PAGAR:</span>
                        <span class="text-2xl font-bold text-[#D9531E]">{{ number_format($total, 2, ',', '.') }} €</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="w-full btn-rust">
                    <span>TRAMITAR PEDIDO</span>
                    <span class="font-mono text-xs">&rarr;</span>
                </a>

                <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6] font-mono text-[11px] text-[#6B6862] space-y-1">
                    <div class="font-bold text-[#171614]">GARANTÍA DE EXPEDICIÓN:</div>
                    <p>Embalaje técnico amortiguado con caja corrugada doble canal y verificación dimensional.</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
