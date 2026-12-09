@extends('layouts.app')

@section('title', 'Acceso al Taller — FORGE 3D')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white border border-[#171614] p-8 space-y-6">
        <div class="space-y-2 text-center">
            <span class="badge-technical badge-rust">IDENTIFICACIÓN</span>
            <h1 class="text-2xl font-bold text-[#171614] tracking-tight">Acceso a Cuenta</h1>
            <p class="text-xs text-[#6B6862] font-mono">Consulta el estado de fabricación de tus archivos y pedidos.</p>
        </div>

        <!-- Quick Demo Accounts Auto-Fill Technical -->
        <div class="p-3.5 bg-[#F9F8F6] border border-[#E2DDD6] space-y-2 font-mono">
            <span class="text-[10px] uppercase font-bold text-[#D9531E] block">// ACCESO RÁPIDO DEMO</span>
            <div class="grid grid-cols-2 gap-2 text-xs">
                <button type="button" onclick="fillDemo('admin@forge3d.com', 'password123')" class="p-2 bg-white hover:bg-[#171614] hover:text-white border border-[#171614] text-[#171614] font-bold text-center transition">
                    ADMIN TALLER
                </button>
                <button type="button" onclick="fillDemo('carlos@ejemplo.com', 'password123')" class="p-2 bg-white hover:bg-[#171614] hover:text-white border border-[#171614] text-[#171614] font-bold text-center transition">
                    CLIENTE CARLOS
                </button>
            </div>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4 font-mono text-xs">
            @csrf

            <div>
                <label for="email" class="block font-bold text-[#171614] uppercase mb-1">Correo Electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-[#171614] focus:outline-none transition">
                @error('email') <p class="text-[#D9531E] text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block font-bold text-[#171614] uppercase">Contraseña</label>
                    <a href="{{ route('password.request') }}" class="text-[11px] text-[#6B6862] hover:underline">¿Olvidada?</a>
                </div>
                <input type="password" id="password" name="password" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-[#171614] focus:outline-none transition">
                @error('password') <p class="text-[#D9531E] text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="border-[#171614] text-[#D9531E] focus:ring-[#D9531E]">
                    <span class="text-[#6B6862]">Recordar terminal</span>
                </label>
            </div>

            <button type="submit" class="w-full btn-rust text-xs font-mono py-3">
                <span>INICIAR SESIÓN</span>
                <span>&rarr;</span>
            </button>
        </form>

        <div class="pt-4 border-t border-[#E2DDD6] text-center font-mono text-xs text-[#6B6862]">
            ¿No tienes cuenta de usuario?
            <a href="{{ route('register') }}" class="text-[#D9531E] hover:underline font-bold ml-1">Crear registro nuevo</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillDemo(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }
</script>
@endpush
@endsection
