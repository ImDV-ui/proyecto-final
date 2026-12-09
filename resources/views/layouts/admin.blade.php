<!DOCTYPE html>
<html lang="es" class="h-full bg-[#F9F8F6] text-[#171614]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Taller Admin — FORGE 3D')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Space Grotesk', system-ui, sans-serif; background-color: #F9F8F6; color: #171614; }
        .font-mono, code, kbd { font-family: 'JetBrains Mono', monospace; }
    </style>
    @stack('styles')
</head>
<body class="min-h-full flex bg-[#F9F8F6] text-[#171614] antialiased">
    <!-- Admin Sidebar Technical Editorial -->
    <aside class="w-64 bg-[#171614] text-[#E2DDD6] border-r border-[#2B2925] flex flex-col shrink-0">
        <!-- Brand -->
        <div class="h-20 px-6 flex items-center justify-between border-b border-[#2B2925]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-[#D9531E] text-white flex items-center justify-center font-mono font-bold text-xs">
                    F3D
                </div>
                <div>
                    <div class="font-mono font-bold text-white text-sm tracking-tight">FORGE<span class="text-[#D9531E]">.3D</span></div>
                    <div class="text-[9px] font-mono text-[#A09A90] uppercase">PANEL TÉCNICO ADMIN</div>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1 font-mono text-xs overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#2B2925] text-white font-bold border-l-2 border-[#D9531E]' : 'text-[#A09A90] hover:text-white hover:bg-[#2B2925]/50' }}">
                <span>// DASHBOARD</span>
            </a>

            <div class="pt-5 pb-1 text-[10px] font-bold text-[#6B6862] uppercase tracking-wider px-3">Catálogo & Físico</div>

            <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-3 px-3 py-2.5 transition {{ request()->routeIs('admin.products.*') ? 'bg-[#2B2925] text-white font-bold border-l-2 border-[#D9531E]' : 'text-[#A09A90] hover:text-white hover:bg-[#2B2925]/50' }}">
                <span>PIEZAS & STOCK</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-3 py-2.5 transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#2B2925] text-white font-bold border-l-2 border-[#D9531E]' : 'text-[#A09A90] hover:text-white hover:bg-[#2B2925]/50' }}">
                <span>CATEGORÍAS</span>
            </a>

            <div class="pt-5 pb-1 text-[10px] font-bold text-[#6B6862] uppercase tracking-wider px-3">Taller & Clientes</div>

            @php
                $pendingCustomCount = \App\Models\CustomOrder::where('status', 'solicitud_recibida')->count();
            @endphp
            <a href="{{ route('admin.custom_orders.index') }}" class="flex items-center justify-between px-3 py-2.5 transition {{ request()->routeIs('admin.custom_orders.*') ? 'bg-[#2B2925] text-white font-bold border-l-2 border-[#D9531E]' : 'text-[#A09A90] hover:text-white hover:bg-[#2B2925]/50' }}">
                <span>ENCARGOS 3D</span>
                @if($pendingCustomCount > 0)
                    <span class="px-1.5 py-0.5 text-[10px] font-bold bg-[#D9531E] text-white">{{ $pendingCustomCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-3 py-2.5 transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#2B2925] text-white font-bold border-l-2 border-[#D9531E]' : 'text-[#A09A90] hover:text-white hover:bg-[#2B2925]/50' }}">
                <span>PEDIDOS TIENDA</span>
            </a>

            <div class="pt-5 pb-1 text-[10px] font-bold text-[#6B6862] uppercase tracking-wider px-3">Usuarios</div>

            <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-3 py-2.5 transition {{ request()->routeIs('admin.users.*') ? 'bg-[#2B2925] text-white font-bold border-l-2 border-[#D9531E]' : 'text-[#A09A90] hover:text-white hover:bg-[#2B2925]/50' }}">
                <span>USUARIOS & RGPD</span>
            </a>
        </nav>

        <!-- Exit & Store Link -->
        <div class="p-4 border-t border-[#2B2925] space-y-2 font-mono text-xs">
            <a href="{{ route('home') }}" class="block px-3 py-2 text-[#A09A90] hover:text-white border border-[#2B2925] hover:border-[#E2DDD6] transition">
                &larr; VOLVER A LA TIENDA
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-[#D9531E] hover:underline">
                    CERRAR SESIÓN
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Admin Workspace -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Top Admin Header -->
        <header class="h-20 bg-white border-b border-[#E2DDD6] px-8 flex items-center justify-between">
            <div class="font-mono text-xs text-[#6B6862]">
                MODO: <span class="font-bold text-[#171614]">CONTROL Y AUDITORÍA DE PRODUCCIÓN</span>
            </div>
            <div class="flex items-center space-x-4 font-mono text-xs">
                <span class="text-[#6B6862]">OPERARIO: <strong class="text-[#171614]">{{ auth()->user()->name }}</strong></span>
                <span class="badge-technical badge-rust">ROOT</span>
            </div>
        </header>

        <!-- Flash alerts -->
        @if(session('success'))
            <div class="bg-[#FDF1EA] border-b border-[#D9531E]/40 py-3 px-8 text-xs font-mono text-[#D9531E]">
                [OK] {{ session('success') }}
            </div>
        @endif

        <main class="p-8">
            @yield('content')
            @yield('admin_content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
