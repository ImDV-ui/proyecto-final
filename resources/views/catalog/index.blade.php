@extends('layouts.app')

@section('title', 'Catálogo de Piezas Técnicas y Stock — FORGE 3D')
@section('meta_description', 'Explora nuestro catálogo de componentes impresos en 3D en stock: soportes técnicos, gaming, repuestos y accesorios en PLA, PETG y TPU.')

@section('content')
<div class="border-b border-[#E2DDD6] bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb & Header -->
        <div class="flex items-center space-x-2 font-mono text-xs text-[#6B6862] mb-3">
            <a href="{{ route('home') }}" class="hover:text-[#171614]">INICIO</a>
            <span>/</span>
            <span class="text-[#D9531E] font-bold">CATÁLOGO FÍSICO</span>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <span class="badge-technical mb-2">INVENTARIO DISPONIBLE</span>
                <h1 class="text-3xl sm:text-4xl font-bold text-[#171614] tracking-tight">Piezas & Modelos en Stock</h1>
                <p class="text-xs sm:text-sm text-[#6B6862] mt-1 max-w-xl">
                    Fabricación aditiva controlada en taller. Componentes listos para embalaje y expedición rápida.
                </p>
            </div>

            <!-- Search Form Technical -->
            <form action="{{ route('catalog.index') }}" method="GET" class="flex items-center gap-2 max-w-md w-full">
                @if(request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                @if(request('material'))
                    <input type="hidden" name="material" value="{{ request('material') }}">
                @endif
                <div class="relative w-full">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por referencia, nombre o uso..." class="w-full bg-[#F9F8F6] border border-[#171614] px-3 py-2 text-xs font-mono text-[#171614] placeholder-[#A09A90] focus:outline-none focus:bg-white transition">
                </div>
                <button type="submit" class="px-4 py-2 bg-[#171614] hover:bg-[#D9531E] text-white font-mono text-xs font-bold uppercase transition">
                    BUSCAR
                </button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        <!-- Sidebar Filters -->
        <aside class="bg-white border border-[#E2DDD6] p-6 lg:sticky lg:top-28 space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                <span class="font-mono text-xs font-bold text-[#171614] uppercase">// FILTROS TÉCNICOS</span>
                @if(request()->hasAny(['categoria', 'material', 'q', 'max_price', 'orden']))
                    <a href="{{ route('catalog.index') }}" class="font-mono text-[11px] text-[#D9531E] hover:underline">REINICIAR</a>
                @endif
            </div>

            <!-- Categorías -->
            <div>
                <h3 class="font-mono text-xs font-bold text-[#171614] uppercase tracking-wider mb-2">Categoría</h3>
                <div class="space-y-1 font-mono text-xs">
                    <a href="{{ route('catalog.index', array_merge(request()->except('categoria', 'page'))) }}" class="flex items-center justify-between px-2 py-1.5 {{ !request('categoria') ? 'bg-[#171614] text-white font-bold' : 'text-[#6B6862] hover:bg-[#F9F8F6] hover:text-[#171614]' }} transition">
                        <span>TODAS</span>
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['categoria' => $category->slug])) }}" class="flex items-center justify-between px-2 py-1.5 {{ request('categoria') === $category->slug ? 'bg-[#D9531E] text-white font-bold' : 'text-[#6B6862] hover:bg-[#F9F8F6] hover:text-[#171614]' }} transition">
                            <span>{{ $category->name }}</span>
                            <span class="text-[10px]">{{ $category->products_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Materiales -->
            <div>
                <h3 class="font-mono text-xs font-bold text-[#171614] uppercase tracking-wider mb-2">Material</h3>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($materials as $mat)
                        <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['material' => request('material') === $mat ? null : $mat])) }}" class="px-2.5 py-1 text-xs font-mono border transition {{ request('material') === $mat ? 'bg-[#171614] text-white border-[#171614] font-bold' : 'bg-[#F9F8F6] text-[#6B6862] border-[#E2DDD6] hover:border-[#171614] hover:text-[#171614]' }}">
                            {{ $mat }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Ordenación -->
            <div>
                <h3 class="font-mono text-xs font-bold text-[#171614] uppercase tracking-wider mb-2">Criterio</h3>
                <form action="{{ route('catalog.index') }}" method="GET" id="sort-form">
                    @foreach(request()->except('orden', 'page') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <select name="orden" onchange="document.getElementById('sort-form').submit()" class="w-full bg-[#F9F8F6] border border-[#E2DDD6] p-2 text-xs font-mono text-[#171614] focus:outline-none focus:border-[#171614]">
                        <option value="novedad" {{ request('orden') === 'novedad' ? 'selected' : '' }}>Más recientes</option>
                        <option value="precio_asc" {{ request('orden') === 'precio_asc' ? 'selected' : '' }}>Precio: Menor a Mayor</option>
                        <option value="precio_desc" {{ request('orden') === 'precio_desc' ? 'selected' : '' }}>Precio: Mayor a Menor</option>
                        <option value="nombre_asc" {{ request('orden') === 'nombre_asc' ? 'selected' : '' }}>Nombre: A — Z</option>
                    </select>
                </form>
            </div>

            <!-- Custom 3D Order Promo Box -->
            <div class="p-4 bg-[#FDF1EA] border border-[#D9531E]/40 space-y-2">
                <span class="font-mono text-[10px] font-bold uppercase text-[#D9531E]">¿PIEZA ESPECÍFICA?</span>
                <p class="text-xs text-[#171614] leading-relaxed">
                    Si necesitas un modelo propio o tolerancias mecánicas especiales, envía tu archivo .STL al taller.
                </p>
                <a href="{{ route('custom_order.create') }}" class="font-mono text-xs font-bold text-[#D9531E] hover:underline block pt-1">
                    SOLICITAR VALORACIÓN &rarr;
                </a>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="lg:col-span-3">
            @if($products->isEmpty())
                <div class="bg-white border border-[#E2DDD6] p-12 text-center">
                    <span class="font-mono text-xs text-[#D9531E] font-bold block mb-2">[VACÍO]</span>
                    <h3 class="text-lg font-bold text-[#171614]">No se encontraron resultados</h3>
                    <p class="text-xs text-[#6B6862] mt-1 max-w-sm mx-auto">
                        No hay referencias en stock que coincidan con estos parámetros. Puedes reiniciar los filtros o solicitar un encargo a medida.
                    </p>
                    <a href="{{ route('catalog.index') }}" class="mt-4 inline-block btn-outline-technical text-xs font-mono">
                        VER TODO EL CATÁLOGO
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="card-editorial flex flex-col justify-between">
                            <div>
                                <a href="{{ route('catalog.show', $product->slug) }}" class="relative aspect-4/3 bg-[#F2EFEB] border-b border-[#E2DDD6] block overflow-hidden">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                    <div class="absolute top-2 left-2 flex flex-wrap gap-1">
                                        <span class="badge-technical bg-white/90">
                                            {{ $product->material }}
                                        </span>
                                        @if($product->isInStock())
                                            <span class="badge-technical text-[#171614] border-[#171614]">
                                                STOCK: {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="badge-technical text-[#D9531E] border-[#D9531E]">
                                                AGOTADO
                                            </span>
                                        @endif
                                    </div>
                                </a>

                                <div class="p-5 space-y-3">
                                    <div class="font-mono text-[10px] text-[#6B6862] uppercase tracking-wider">
                                        {{ $product->category->name }}
                                    </div>
                                    <h3 class="text-base font-bold text-[#171614] hover:text-[#D9531E] transition">
                                        <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>
                                    <p class="text-xs text-[#6B6862] line-clamp-2 leading-relaxed">
                                        {{ $product->description }}
                                    </p>

                                    <div class="pt-2 border-t border-[#E2DDD6] flex items-center justify-between font-mono text-[11px] text-[#6B6862]">
                                        <span>CAPA: {{ $product->layer_height }}</span>
                                        <span>INFILL: {{ $product->infill_percentage }}%</span>
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 pt-0 border-t border-[#E2DDD6] mt-4 flex items-center justify-between">
                                <div>
                                    <span class="font-mono text-[10px] text-[#6B6862] block">PVP</span>
                                    <span class="text-lg font-mono font-bold text-[#171614]">{{ $product->formatted_price }}</span>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('catalog.show', $product->slug) }}" class="p-2 border border-[#E2DDD6] hover:border-[#171614] text-[#171614] transition" title="Ver ficha">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" @if(!$product->isInStock()) disabled @endif class="px-3 py-2 text-xs font-mono font-bold uppercase transition {{ $product->isInStock() ? 'bg-[#171614] text-white hover:bg-[#D9531E]' : 'bg-[#E2DDD6] text-[#A09A90] cursor-not-allowed' }}">
                                            + COMPRAR
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8 font-mono">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
