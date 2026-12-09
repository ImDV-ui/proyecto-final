<!DOCTYPE html>
<html lang="es" class="h-full bg-[#F9F8F6] text-[#171614]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FORGE 3D — Taller de Fabricación Aditiva & Catálogo')</title>
    <meta name="description" content="@yield('meta_description', 'Taller editorial de impresión 3D industrial. Venta de productos con stock físico y presupuestación bajo demanda para archivos STL/OBJ.')">
    
    <!-- Google Fonts: Space Grotesk + JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Space Grotesk', system-ui, sans-serif;
            background-color: #F9F8F6;
            color: #171614;
        }
        .font-mono, code, kbd {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-full flex flex-col bg-[#F9F8F6] text-[#171614] antialiased selection:bg-[#D9531E] selection:text-white">
    <!-- Top Technical Ticker Bar -->
    <div class="bg-[#171614] text-[#E2DDD6] border-b border-[#2B2925] py-2 px-4 text-xs font-mono">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <span class="inline-block w-2 h-2 rounded-full bg-[#D9531E]"></span>
                <span class="tracking-wider uppercase">Taller Activo: Capacidad CoreXY al 82%</span>
                <span class="hidden md:inline text-[#6B6862]">|</span>
                <span class="hidden md:inline text-[#A09A90]">Tolerancias nominales ISO ±0.12mm</span>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-[#A09A90]">Envío gratis &gt; 50€</span>
                <a href="{{ route('custom_order.create') }}" class="text-[#D9531E] hover:underline font-bold">
                    Subir plano .STL &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-50 bg-[#F9F8F6]/95 backdrop-blur border-b border-[#E2DDD6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Identity -->
                <a href="{{ route('home') }}" class="flex items-center space-x-4 group">
                    <div class="w-10 h-10 border border-[#171614] bg-[#171614] text-white flex items-center justify-center font-mono font-bold text-sm tracking-tighter group-hover:bg-[#D9531E] group-hover:border-[#D9531E] transition">
                        F3D
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xl font-bold tracking-tight text-[#171614] uppercase">Forge<span class="text-[#D9531E]">.3D</span></span>
                            <span class="text-[10px] font-mono font-semibold px-1.5 py-0.5 border border-[#171614] text-[#171614] uppercase tracking-wider">LAB / 01</span>
                        </div>
                        <p class="text-[11px] font-mono text-[#6B6862] tracking-wider uppercase">Fabricación Aditiva & Taller</p>
                    </div>
                </a>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8 font-mono text-xs uppercase tracking-wider font-semibold">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#D9531E] border-b-2 border-[#D9531E] pb-1' : 'text-[#6B6862] hover:text-[#171614]' }} transition">
                        01. Inicio
                    </a>
                    <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'text-[#D9531E] border-b-2 border-[#D9531E] pb-1' : 'text-[#6B6862] hover:text-[#171614]' }} transition">
                        02. Catálogo Piezas
                    </a>
                    <a href="{{ route('custom_order.create') }}" class="inline-flex items-center space-x-1.5 px-3 py-1.5 border border-[#171614] {{ request()->routeIs('custom_order.*') ? 'bg-[#171614] text-white' : 'bg-transparent text-[#171614] hover:bg-[#171614] hover:text-white' }} transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D9531E]"></span>
                        <span>03. Encargos a Medida</span>
                    </a>
                </nav>

                <!-- User & Cart Area -->
                <div class="flex items-center space-x-4">
                    @php
                        $cartItems = session('cart', []);
                        $cartCount = array_sum(array_column($cartItems, 'quantity'));
                    @endphp
                    <!-- Cart Indicator -->
                    <a href="{{ route('cart.index') }}" id="cart-button" class="relative inline-flex items-center space-x-2 px-3 py-2 border border-[#E2DDD6] hover:border-[#171614] bg-white transition group" title="Ver carrito">
                        <svg class="w-4 h-4 text-[#171614]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span class="font-mono text-xs font-bold tracking-tight">CARRITO</span>
                        @if($cartCount > 0)
                            <span class="ml-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[11px] font-mono font-bold bg-[#D9531E] text-white">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <!-- Authenticated User Menu -->
                        <div class="flex items-center space-x-2">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center space-x-1 px-2.5 py-1.5 border border-[#171614] bg-[#171614] text-white text-xs font-mono font-semibold hover:bg-[#D9531E] hover:border-[#D9531E] transition">
                                    <span>PANEL CONTROL</span>
                                </a>
                            @endif

                            <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 px-3 py-1.5 border border-[#E2DDD6] hover:border-[#171614] bg-white transition">
                                <span class="w-6 h-6 rounded-none bg-[#171614] text-white flex items-center justify-center font-mono font-bold text-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline text-xs font-mono font-semibold">{{ Str::limit(auth()->user()->name, 12) }}</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="p-2 border border-[#E2DDD6] hover:border-[#D9531E] hover:text-[#D9531E] text-[#6B6862] transition" title="Cerrar sesión">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Guest Access -->
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('login') }}" class="text-xs font-mono font-bold text-[#171614] hover:text-[#D9531E] px-2 py-1 transition">
                                ACCEDER
                            </a>
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex text-xs font-mono font-bold bg-[#171614] text-white hover:bg-[#D9531E] px-3 py-2 transition">
                                REGISTRO
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Flow -->
    <main class="flex-1">
        <!-- Flash Alerts -->
        @if(session('success'))
            <div class="bg-[#FDF1EA] border-b border-[#D9531E]/40 py-3 px-4 text-xs font-mono text-[#D9531E] flex items-center justify-between">
                <div class="max-w-7xl mx-auto flex items-center space-x-2 w-full">
                    <span class="font-bold">[OK]</span>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-[#FDF2F2] border-b border-red-500/40 py-3 px-4 text-xs font-mono text-red-700 flex items-center justify-between">
                <div class="max-w-7xl mx-auto flex items-center space-x-2 w-full">
                    <span class="font-bold">[ERROR]</span>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Editorial Footer -->
    <footer class="bg-[#171614] text-[#E2DDD6] border-t border-[#2B2925] mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12">
                <!-- Col 1: Identity & Spec -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center space-x-2">
                        <span class="text-2xl font-bold tracking-tight text-white uppercase font-sans">Forge<span class="text-[#D9531E]">.3D</span></span>
                        <span class="text-[10px] font-mono px-1.5 py-0.5 border border-[#3A3833] text-[#A09A90]">REV 2.4</span>
                    </div>
                    <p class="text-xs text-[#A09A90] font-sans leading-relaxed max-w-sm">
                        Estudio y taller técnico especializado en fabricación aditiva. Producción en serie corta, piezas mecánicas funcionales y prototipado rápido bajo demanda.
                    </p>
                    <div class="pt-2 font-mono text-[11px] text-[#6B6862] space-y-1">
                        <div>PARQUE INDUSTRIAL TÉCNICO · NAVE 04</div>
                        <div>ESPECIFICACIÓN: FDM DIRECT DRIVE & SLA 8K</div>
                    </div>
                </div>

                <!-- Col 2: Catálogo & Líneas -->
                <div class="md:col-span-3 space-y-3 font-mono text-xs">
                    <div class="text-[#D9531E] font-bold uppercase tracking-wider text-[11px]">Líneas de Producción</div>
                    <ul class="space-y-2 text-[#A09A90]">
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-white transition">Catálogo en Stock</a></li>
                        <li><a href="{{ route('custom_order.create') }}" class="hover:text-white transition">Presupuesto .STL / .OBJ</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'accesorios-desk']) }}" class="hover:text-white transition">Desk & Workspace</a></li>
                        <li><a href="{{ route('catalog.index', ['category' => 'piezas-mecanicas']) }}" class="hover:text-white transition">Piezas de Ingeniería</a></li>
                    </ul>
                </div>

                <!-- Col 3: Legal & Garantía -->
                <div class="md:col-span-4 space-y-3 font-mono text-xs">
                    <div class="text-[#D9531E] font-bold uppercase tracking-wider text-[11px]">Marco Legal & RGPD</div>
                    <ul class="space-y-2 text-[#A09A90]">
                        <li><a href="{{ route('legal.privacy') }}" class="hover:text-white transition">Política de Privacidad y RGPD</a></li>
                        <li><a href="{{ route('legal.terms') }}" class="hover:text-white transition">Términos de Servicio & Tolerancias</a></li>
                        <li><a href="{{ route('legal.notice') }}" class="hover:text-white transition">Aviso Legal & Identificación Fiscal</a></li>
                    </ul>
                    <div class="pt-3 border-t border-[#2B2925] text-[10px] text-[#6B6862]">
                        Todos los archivos subidos al presupuestador están sujetos a estricta confidencialidad técnica (NDA implícito de taller).
                    </div>
                </div>
            </div>

            <!-- Bottom Hairline -->
            <div class="mt-12 pt-6 border-t border-[#2B2925] flex flex-col sm:flex-row items-center justify-between text-[11px] font-mono text-[#6B6862]">
                <div>&copy; {{ date('Y') }} FORGE 3D LABS S.L. — TODOS LOS DERECHOS RESERVADOS.</div>
                <div class="mt-2 sm:mt-0 flex space-x-4">
                    <span>ESP / EUR (€)</span>
                    <span>SISTEMA: VITE + TAILWIND</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
