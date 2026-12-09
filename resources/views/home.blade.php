@extends('layouts.app')

@section('title', 'FORGE 3D — Taller de Fabricación Aditiva & Catálogo')
@section('meta_description', 'Taller editorial de impresión 3D industrial. Venta de productos con stock físico y presupuestación técnica para archivos STL y OBJ.')

@section('content')
<!-- Technical Hero Section: Split Editorial Asymmetrical Layout -->
<section class="border-b border-[#E2DDD6] bg-[#F9F8F6] blueprint-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <!-- Left Editorial Intro & Index -->
            <div class="lg:col-span-7 flex flex-col justify-between space-y-8 pr-0 lg:pr-6">
                <div class="space-y-6">
                    <!-- Technical Meta Badge -->
                    <div class="flex items-center space-x-3">
                        <span class="badge-technical badge-rust">FABRICACIÓN ADITIVA</span>
                        <span class="font-mono text-xs text-[#6B6862]">DISPONIBILIDAD INMEDIATA + PROTOTIPADO</span>
                    </div>

                    <!-- Editorial Headline -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-[#171614] leading-[1.08]">
                        Precisión micrométrica.<br>
                        Producción en <span class="text-[#D9531E] underline decoration-2 underline-offset-4">serie corta</span> y piezas bajo plano.
                    </h1>

                    <p class="text-base sm:text-lg text-[#6B6862] max-w-xl leading-relaxed">
                        Resolvemos la brecha entre el diseño digital y la pieza física. Disponemos de un catálogo con stock real y un servicio técnico de fabricación personalizada a partir de tus archivos <strong class="text-[#171614] font-mono">.STL</strong>, <strong class="text-[#171614] font-mono">.OBJ</strong> y <strong class="text-[#171614] font-mono">.STEP</strong>.
                    </p>
                </div>

                <!-- CTAs & Technical Index Buttons -->
                <div class="pt-4 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('catalog.index') }}" class="btn-rust">
                        <span>EXPLORAR CATÁLOGO EN STOCK</span>
                        <span class="font-mono text-xs">→</span>
                    </a>
                    <a href="{{ route('custom_order.create') }}" class="btn-outline-technical">
                        <span>SOLICITAR PRESUPUESTO 3D</span>
                        <span class="font-mono text-xs text-[#D9531E]">● STL</span>
                    </a>
                </div>

                <!-- Technical Specs Strip -->
                <div class="pt-6 border-t border-[#E2DDD6] grid grid-cols-3 gap-6 font-mono text-xs">
                    <div>
                        <span class="text-[#6B6862] block">TOLERANCIA NOMINAL</span>
                        <span class="text-lg font-bold text-[#171614]">±0.12 mm</span>
                    </div>
                    <div>
                        <span class="text-[#6B6862] block">MATERIALES BASE</span>
                        <span class="text-lg font-bold text-[#171614]">PLA+ / PETG / TPU</span>
                    </div>
                    <div>
                        <span class="text-[#6B6862] block">EVALUACIÓN TÉCNICA</span>
                        <span class="text-lg font-bold text-[#D9531E]">24 / 48 H</span>
                    </div>
                </div>
            </div>

            <!-- Right Featured Workshop Spec Card -->
            <div class="lg:col-span-5 bg-white border border-[#171614] p-6 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-[#E2DDD6] pb-3 text-xs font-mono">
                        <span class="text-[#D9531E] font-bold">FICHA DE BANCO DE PRUEBAS</span>
                        <span class="text-[#6B6862]">REF // LAB-COREXY</span>
                    </div>

                    <div class="aspect-4/3 bg-[#F2EFEB] border border-[#E2DDD6] relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1581092335397-9583fe92d232?auto=format&fit=crop&w=900&q=80" alt="Pieza técnica de impresión 3D industrial" class="w-full h-full object-cover grayscale contrast-125 hover:grayscale-0 transition duration-500">
                        <div class="absolute bottom-2 left-2 bg-[#171614] text-white px-2 py-1 font-mono text-[10px] uppercase">
                            BOQUILLA 0.4MM ENDURACIDA
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h3 class="text-lg font-bold text-[#171614] uppercase">Taller de Maquinaria Direct Drive</h3>
                        <p class="text-xs text-[#6B6862] leading-relaxed">
                            Supervisamos cada archivo para garantizar viabilidad estructural: análisis de voladizos sin soportes, contracción térmica según orientación y optimización de densidad de infill por cálculo mecánico.
                        </p>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E2DDD6] mt-4 flex items-center justify-between font-mono text-xs">
                    <span class="text-[#171614] font-semibold">ESTADO: RECEPCIÓN ABIERTA</span>
                    <a href="{{ route('custom_order.create') }}" class="text-[#D9531E] font-bold hover:underline">
                        Subir geometría &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Two Pillars Architecture (Stock vs Custom) -->
<section class="border-b border-[#E2DDD6] bg-[#FFFFFF]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-[#171614] pb-4 mb-10">
            <div>
                <span class="font-mono text-xs text-[#D9531E] uppercase font-bold tracking-wider">// ARQUITECTURA DEL SERVICIO</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#171614] mt-1">Dos canales de producción estructurados</h2>
            </div>
            <div class="font-mono text-xs text-[#6B6862] mt-2 md:mt-0">
                PRODUCCIÓN PROPIA + SERVICIO A MEDIDA
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Channel 1: Catálogo Estándar -->
            <div class="p-8 bg-[#F9F8F6] border border-[#E2DDD6] hover:border-[#171614] transition space-y-6">
                <div class="flex items-center justify-between border-b border-[#E2DDD6] pb-3">
                    <span class="font-mono text-xs font-bold text-[#171614]">CANAL 01 // CATÁLOGO</span>
                    <span class="badge-technical">STOCK FÍSICO</span>
                </div>
                <h3 class="text-xl font-bold text-[#171614]">Piezas validadas listas para despacho</h3>
                <p class="text-sm text-[#6B6862] leading-relaxed">
                    Soportes ergonómicos, organizadores modulares y accesorios probados en taller. Con acabado superficial verificado, selección de color y salida inmediata en 24h laborables.
                </p>
                <ul class="space-y-2 font-mono text-xs text-[#171614]">
                    <li class="flex items-center space-x-2">
                        <span class="text-[#D9531E] font-bold">+</span>
                        <span>Precios cerrados con desglose de IVA transparente.</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="text-[#D9531E] font-bold">+</span>
                        <span>Muestrarios de color y materiales PLA/PETG exactos.</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="text-[#D9531E] font-bold">+</span>
                        <span>Adición inmediata al carrito y pago cifrado SSL.</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-[#E2DDD6]">
                    <a href="{{ route('catalog.index') }}" class="font-mono text-xs font-bold text-[#D9531E] hover:underline flex items-center space-x-1">
                        <span>CONSULTAR STOCK DISPONIBLE</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Channel 2: Encargos a Medida -->
            <div class="p-8 bg-[#F9F8F6] border border-[#E2DDD6] hover:border-[#171614] transition space-y-6">
                <div class="flex items-center justify-between border-b border-[#E2DDD6] pb-3">
                    <span class="font-mono text-xs font-bold text-[#D9531E]">CANAL 02 // PERSONALIZADO</span>
                    <span class="badge-technical badge-rust">VALORACIÓN TÉCNICA</span>
                </div>
                <h3 class="text-xl font-bold text-[#171614]">Impresión bajo demanda de modelos 3D</h3>
                <p class="text-sm text-[#6B6862] leading-relaxed">
                    Carga tus planos tridimensionales o describe una pieza técnica de recambio. Nuestro equipo asigna el tiempo de máquina, material óptimo y emite un presupuesto formal vinculante.
                </p>
                <ul class="space-y-2 font-mono text-xs text-[#171614]">
                    <li class="flex items-center space-x-2">
                        <span class="text-[#D9531E] font-bold">+</span>
                        <span>Formatos aceptados: .STL, .OBJ, .STEP y .ZIP.</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="text-[#D9531E] font-bold">+</span>
                        <span>Configuración de infill (15% a 100% sólido macizo).</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="text-[#D9531E] font-bold">+</span>
                        <span>Monitorización paso a paso en panel de usuario.</span>
                    </li>
                </ul>
                <div class="pt-4 border-t border-[#E2DDD6]">
                    <a href="{{ route('custom_order.create') }}" class="font-mono text-xs font-bold text-[#D9531E] hover:underline flex items-center space-x-1">
                        <span>CONFIGURAR NUEVO ENCARGO 3D</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categorías del Taller -->
<section class="border-b border-[#E2DDD6] bg-[#F9F8F6] py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-[#E2DDD6] pb-4 mb-8">
            <div>
                <span class="font-mono text-xs text-[#6B6862] uppercase font-bold tracking-wider">// CLASIFICACIÓN DE CATÁLOGO</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#171614] mt-1">Líneas de producto especializadas</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="font-mono text-xs font-bold text-[#D9531E] hover:underline mt-2 md:mt-0">
                VER TODAS LAS CATEGORÍAS &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('catalog.index', ['categoria' => $category->slug]) }}" class="bg-white border border-[#E2DDD6] hover:border-[#171614] p-5 text-left transition group block">
                    <div class="font-mono text-[10px] text-[#6B6862] mb-3 group-hover:text-[#D9531E] transition">
                        CAT // 0{{ $loop->iteration }}
                    </div>
                    <div class="font-bold text-[#171614] text-sm group-hover:text-[#D9531E] transition">
                        {{ $category->name }}
                    </div>
                    <div class="font-mono text-xs text-[#6B6862] mt-2">
                        {{ $category->products_count }} referencias
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Productos Destacados con Estética de Catálogo Técnico -->
<section class="border-b border-[#E2DDD6] bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-[#171614] pb-4 mb-8">
            <div>
                <span class="font-mono text-xs text-[#D9531E] uppercase font-bold tracking-wider">// DESTACADOS DEL TALLER</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#171614] mt-1">Piezas en stock para entrega inmediata</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="font-mono text-xs font-bold text-[#171614] hover:text-[#D9531E] transition mt-2 md:mt-0">
                ÍNDICE COMPLETO &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProducts as $product)
                <div class="card-editorial flex flex-col justify-between">
                    <div>
                        <!-- Product Image Box -->
                        <a href="{{ route('catalog.show', $product->slug) }}" class="relative aspect-4/3 bg-[#F2EFEB] border-b border-[#E2DDD6] block overflow-hidden">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            <div class="absolute top-2 left-2 flex flex-wrap gap-1">
                                <span class="badge-technical bg-white/90">
                                    {{ $product->material }}
                                </span>
                                @if($product->stock > 0)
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

                        <!-- Product Specs -->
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

                            <!-- Micro Specs -->
                            <div class="pt-2 border-t border-[#E2DDD6] flex items-center justify-between font-mono text-[11px] text-[#6B6862]">
                                <span>CAPA: {{ $product->layer_height }}</span>
                                <span>INFILL: {{ $product->infill_percentage }}%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Price & Buy Action -->
                    <div class="p-5 pt-0 border-t border-[#E2DDD6] mt-4 flex items-center justify-between">
                        <div>
                            <span class="font-mono text-[10px] text-[#6B6862] block">PRECIO FINAL</span>
                            <span class="text-lg font-mono font-bold text-[#171614]">{{ $product->formatted_price }}</span>
                        </div>

                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" @if(!$product->isInStock()) disabled @endif class="inline-flex items-center space-x-1.5 px-3 py-2 text-xs font-mono font-bold uppercase transition {{ $product->isInStock() ? 'bg-[#171614] text-white hover:bg-[#D9531E]' : 'bg-[#E2DDD6] text-[#A09A90] cursor-not-allowed' }}">
                                <span>+ AÑADIR</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Stepper Explicativo: Flujo Editorial de 5 Fases -->
<section class="bg-[#F9F8F6] py-16 blueprint-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="border-b border-[#171614] pb-4 mb-10 flex flex-col md:flex-row md:items-end justify-between">
            <div>
                <span class="font-mono text-xs text-[#D9531E] uppercase font-bold tracking-wider">// PROTOCOLO DE FABRICACIÓN</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#171614] mt-1">Cómo tramitamos tu encargo 3D paso a paso</h2>
            </div>
            <span class="font-mono text-xs text-[#6B6862] mt-2 md:mt-0">TRAZABILIDAD 100% GARANTIZADA</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="bg-white border border-[#171614] p-5 space-y-2">
                <div class="font-mono text-xs font-bold text-[#D9531E]">ETAPA 01</div>
                <h4 class="font-bold text-sm text-[#171614]">Subida de Plano</h4>
                <p class="text-xs text-[#6B6862] leading-relaxed">Adjuntas tu archivo STL/OBJ con notas de uso y selección de material.</p>
            </div>

            <div class="bg-white border border-[#E2DDD6] p-5 space-y-2">
                <div class="font-mono text-xs font-bold text-[#171614]">ETAPA 02</div>
                <h4 class="font-bold text-sm text-[#171614]">Cálculo & Slicing</h4>
                <p class="text-xs text-[#6B6862] leading-relaxed">El taller analiza espesores, peso en gramos y fija el presupuesto exacto.</p>
            </div>

            <div class="bg-white border border-[#E2DDD6] p-5 space-y-2">
                <div class="font-mono text-xs font-bold text-[#171614]">ETAPA 03</div>
                <h4 class="font-bold text-sm text-[#171614]">Aprobación y Pago</h4>
                <p class="text-xs text-[#6B6862] leading-relaxed">Revisas el importe en tu panel y confirmas la orden de producción.</p>
            </div>

            <div class="bg-white border border-[#E2DDD6] p-5 space-y-2">
                <div class="font-mono text-xs font-bold text-[#171614]">ETAPA 04</div>
                <h4 class="font-bold text-sm text-[#171614]">Impresión & Post</h4>
                <p class="text-xs text-[#6B6862] leading-relaxed">Fabricación en máquina calibrada, desbaste de soportes y control de calidad.</p>
            </div>

            <div class="bg-white border border-[#E2DDD6] p-5 space-y-2">
                <div class="font-mono text-xs font-bold text-[#171614]">ETAPA 05</div>
                <h4 class="font-bold text-sm text-[#171614]">Expedición</h4>
                <p class="text-xs text-[#6B6862] leading-relaxed">Embalaje reforzado y entrega directa con número de seguimiento en 24h.</p>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-[#E2DDD6] flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="font-mono text-xs text-[#6B6862]">¿DUDAS SOBRE FORMATOS O TOLERANCIAS MECÁNICAS?</span>
            <a href="{{ route('custom_order.create') }}" class="btn-rust">
                <span>INICIAR ENCARGO DE IMPRESIÓN</span>
                <span class="font-mono text-xs">→</span>
            </a>
        </div>
    </div>
</section>
@endsection
