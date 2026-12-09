@extends('layouts.app')

@section('title', 'Recuperar Contraseña - Forge3D')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="glass-panel rounded-2xl p-8 border border-slate-800 space-y-6 shadow-2xl">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 mx-auto rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center text-cyan-400 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-white font-heading">Recuperar Contraseña</h1>
            <p class="text-xs text-slate-400">Introduce el correo electrónico asociado a tu cuenta para restablecer tu clave.</p>
        </div>

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-300 mb-1">Correo Electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                @error('email') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs transition">
                Continuar al Restablecimiento
            </button>
        </form>

        <div class="pt-4 border-t border-slate-800 text-center text-xs">
            <a href="{{ route('login') }}" class="text-slate-400 hover:text-white">&larr; Volver a iniciar sesión</a>
        </div>
    </div>
</div>
@endsection
