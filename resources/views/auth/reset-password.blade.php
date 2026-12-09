@extends('layouts.app')

@section('title', 'Nueva Contraseña - Forge3D')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="glass-panel rounded-2xl p-8 border border-slate-800 space-y-6 shadow-2xl">
        <div class="text-center space-y-2">
            <h1 class="text-2xl font-bold text-white font-heading">Definir Nueva Contraseña</h1>
            <p class="text-xs text-slate-400">Introduce tu nueva clave de acceso para tu cuenta.</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-300 mb-1">Nueva Contraseña</label>
                <input type="password" id="password" name="password" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                @error('password') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1">Confirmar Contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs transition">
                Guardar Contraseña y Acceder
            </button>
        </form>
    </div>
</div>
@endsection
