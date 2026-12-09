@extends('layouts.app')

@section('title', $product->name . ' — Ficha Técnica | FORGE 3D')
@section('meta_description', 'Ficha técnica y pedido de ' . $product->name . '. Fabricación en ' . $product->material . ' con tolerancias controladas y opciones de color.')

@section('content')
<div class="border-b border-[#E2DDD6] bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 font-mono text-xs text-[#6B6862]">
            <a href="{{ route('home') }}" class="hover:text-[#171614]">INICIO</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-[#171614]">CATÁLOGO</a>
            <span>/</span>
            <a href="{{ route('catalog.index', ['categoria' => $product->category->slug]) }}" class="hover:text-[#171614]">{{ strtoupper($product->category->name) }}</a>
            <span>/</span>
            <span class="text-[#D9531E] font-bold truncate max-w-xs">{{ strtoupper($product->name) }}</span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- Left: Image Gallery & Technical Specs Box -->
        <div class="lg:col-span-7 space-y-6">
            <div class="relative aspect-4/3 bg-[#F2EFEB] border border-[#171614] overflow-hidden">
                <img id="main-product-image" src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                <div class="absolute top-3 left-3 flex gap-2">
                    <span class="badge-technical bg-white/90">
                        {{ $product->material }}
                    </span>
                    @if($product->isInStock())
                        <span class="badge-technical text-[#171614] border-[#171614] bg-white">
                            STOCK: {{ $product->stock }} UDS
                        </span>
                    @else
                        <span class="badge-technical text-[#D9531E] border-[#D9531E] bg-[#FDF1EA]">
                            SIN STOCK
                        </span>
                    @endif
                </div>
            </div>

            <!-- Thumbnail Carousel/Gallery -->
            @php
                $gallery = $product->gallery ?: [$product->image_url];
            @endphp
            @if(count($gallery) > 1)
                <div class="flex items-center space-x-3 overflow-x-auto pb-2">
                    @foreach($gallery as $idx => $img)
                        <button type="button" onclick="document.getElementById('main-product-image').src = '{{ $img }}'" class="w-20 h-20 bg-[#F2EFEB] border border-[#E2DDD6] hover:border-[#171614] transition shrink-0">
                            <img src="{{ $img }}" alt="Miniatura {{ $idx + 1 }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif

            <!-- Technical Specifications Table (Editorial) -->
            <div class="bg-white border border-[#171614] p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-[#171614] pb-3">
                    <span class="font-mono text-xs font-bold text-[#171614] uppercase">// ESPECIFICACIONES DE TALLER</span>
                    <span class="font-mono text-[11px] text-[#6B6862]">PARÁMETROS SLICING</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 font-mono text-xs">
                    <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                        <span class="text-[#6B6862] block text-[10px]">MATERIAL BASE</span>
                        <strong class="text-[#171614] text-sm">{{ $product->material }}</strong>
                    </div>
                    <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                        <span class="text-[#6B6862] block text-[10px]">DIMENSIONES</span>
                        <strong class="text-[#171614] text-sm">{{ $product->dimensions ?: 'Estándar' }}</strong>
                    </div>
                    <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                        <span class="text-[#6B6862] block text-[10px]">ALTURA DE CAPA</span>
                        <strong class="text-[#D9531E] text-sm">{{ $product->layer_height }}</strong>
                    </div>
                    <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                        <span class="text-[#6B6862] block text-[10px]">RELLENO (INFILL)</span>
                        <strong class="text-[#171614] text-sm">{{ $product->infill_percentage }}% Gyroid</strong>
                    </div>
                    <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                        <span class="text-[#6B6862] block text-[10px]">PESO NETO</span>
                        <strong class="text-[#171614] text-sm">{{ $product->weight_grams }} gr</strong>
                    </div>
                    <div class="p-3 bg-[#F9F8F6] border border-[#E2DDD6]">
                        <span class="text-[#6B6862] block text-[10px]">TOLERANCIA</span>
                        <strong class="text-[#171614] text-sm">±0.12 mm</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Details, Color Selector & Add to Cart -->
        <div class="lg:col-span-5 space-y-6">
            <div class="space-y-2 border-b border-[#E2DDD6] pb-6">
                <span class="font-mono text-xs font-bold text-[#D9531E] uppercase tracking-wider">{{ $product->category->name }}</span>
                <h1 class="text-3xl font-bold text-[#171614] tracking-tight leading-tight">{{ $product->name }}</h1>
                <div class="flex items-baseline space-x-3 pt-3">
                    <span class="text-3xl font-mono font-bold text-[#171614]">{{ $product->formatted_price }}</span>
                    <span class="font-mono text-xs text-[#6B6862]">IVA INCLUIDO (21%)</span>
                </div>
            </div>

            <div class="text-sm text-[#6B6862] leading-relaxed">
                {{ $product->description }}
            </div>

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-6 pt-4 border-t border-[#E2DDD6]">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Selector de Color -->
                @if(!empty($product->colors))
                    <div>
                        <div class="flex items-center justify-between font-mono text-xs mb-2">
                            <span class="font-bold text-[#171614]">COLOR DE FILAMENTO:</span>
                            <span id="selected-color-name" class="text-[#D9531E] font-bold">{{ $product->colors[0] }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->colors as $index => $color)
                                <label class="cursor-pointer">
                                    <input type="radio" name="color" value="{{ $color }}" {{ $index === 0 ? 'checked' : '' }} onchange="document.getElementById('selected-color-name').innerText = '{{ $color }}'" class="peer sr-only">
                                    <span class="inline-block px-3 py-1.5 font-mono text-xs border border-[#E2DDD6] bg-[#F9F8F6] text-[#171614] peer-checked:bg-[#171614] peer-checked:text-white peer-checked:border-[#171614] transition">
                                        {{ $color }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Selector de Cantidad y Botón Comprar -->
                <div class="space-y-3">
                    <div class="flex items-center space-x-4">
                        <div class="w-32">
                            <label for="quantity" class="font-mono text-xs text-[#6B6862] block mb-1">CANTIDAD</label>
                            <div class="flex items-center border border-[#171614] bg-white">
                                <button type="button" onclick="const q = document.getElementById('quantity'); if(q.value > 1) q.value--;" class="px-3 py-2 text-[#171614] hover:bg-[#F9F8F6] font-mono text-sm font-bold transition">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-full text-center font-mono text-xs font-bold text-[#171614] focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" onclick="const q = document.getElementById('quantity'); if(q.value < {{ $product->stock }}) q.value++;" class="px-3 py-2 text-[#171614] hover:bg-[#F9F8F6] font-mono text-sm font-bold transition">+</button>
                            </div>
                        </div>

                        <div class="flex-1 pt-5">
                            <button type="submit" @if(!$product->isInStock()) disabled @endif class="w-full inline-flex items-center justify-center space-x-2 py-3 px-6 text-sm font-mono font-bold uppercase transition {{ $product->isInStock() ? 'btn-rust' : 'bg-[#E2DDD6] text-[#A09A90] cursor-not-allowed border border-[#E2DDD6]' }}">
                                <span>{{ $product->isInStock() ? '+ AÑADIR A LA CESTA' : 'AGOTADO EN STOCK' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Guarantee Badges Editorial -->
            <div class="pt-6 border-t border-[#E2DDD6] space-y-2 font-mono text-xs text-[#6B6862]">
                <div class="flex items-center space-x-2">
                    <span class="text-[#D9531E] font-bold">✓</span>
                    <span>Inspección dimensional por calibre digital antes de envío.</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-[#D9531E] font-bold">✓</span>
                    <span>Despacho en 24h laborables con tracking de mensajería.</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-[#D9531E] font-bold">✓</span>
                    <span>Embalaje amortiguado antihumedad y biodegradable.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="mt-20 pt-10 border-t border-[#171614]">
            <div class="flex items-center justify-between mb-6">
                <span class="font-mono text-xs font-bold text-[#D9531E] uppercase">// REFERENCIAS AFINES</span>
                <h2 class="text-xl font-bold text-[#171614]">Otras piezas en {{ $product->category->name }}</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="card-editorial flex flex-col justify-between">
                        <a href="{{ route('catalog.show', $rel->slug) }}" class="relative aspect-4/3 bg-[#F2EFEB] border-b border-[#E2DDD6] block overflow-hidden">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover">
                        </a>
                        <div class="p-4 space-y-2">
                            <h3 class="text-sm font-bold text-[#171614] hover:text-[#D9531E] transition line-clamp-1">
                                <a href="{{ route('catalog.show', $rel->slug) }}">{{ $rel->name }}</a>
                            </h3>
                            <div class="flex items-center justify-between font-mono text-xs">
                                <span class="text-[#6B6862]">{{ $rel->material }}</span>
                                <span class="font-bold text-[#171614]">{{ $rel->formatted_price }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
