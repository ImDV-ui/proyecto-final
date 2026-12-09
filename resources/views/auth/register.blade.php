@extends('layouts.app')

@section('title', 'Registro de Usuario - Forge3D')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 py-12">
    <div class="glass-panel rounded-2xl p-8 border border-slate-800 space-y-6 shadow-2xl">
        <div class="text-center space-y-2">
            <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-tr from-cyan-400 to-indigo-600 flex items-center justify-center font-bold text-white shadow-lg shadow-cyan-500/20 mb-3">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-white font-heading">Crear Cuenta en Forge3D</h1>
            <p class="text-xs text-slate-400">Regístrate para realizar compras y solicitar encargos 3D a medida.</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-semibold text-slate-300 mb-1">Nombre Completo *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    @error('name') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="block text-xs font-semibold text-slate-300 mb-1">Correo Electrónico *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    @error('email') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 mb-1">Contraseña (Mín. 6 caracteres) *</label>
                    <input type="password" id="password" name="password" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    @error('password') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1">Repetir Contraseña *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-300 mb-1">Teléfono</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+34 600 000 000" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                </div>

                <div>
                    <label for="postal_code" class="block text-xs font-semibold text-slate-300 mb-1">Código Postal</label>
                    <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" placeholder="28001" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="block text-xs font-semibold text-slate-300 mb-1">Dirección de Entrega</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Calle, número, piso..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                </div>

                <div class="sm:col-span-2">
                    <label for="city" class="block text-xs font-semibold text-slate-300 mb-1">Ciudad</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="Madrid, Barcelona, Valencia..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                </div>
            </div>

            <!-- RGPD Checkbox -->
            <div class="pt-3 border-t border-slate-800">
                <label class="flex items-start space-x-3 cursor-pointer">
                    <input type="checkbox" name="rgpd_accepted" value="1" required class="mt-0.5 rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500">
                    <span class="text-xs text-slate-400">
                        He leído y consiento expresamente el tratamiento de mis datos de conformidad con la <a href="{{ route('legal.privacy') }}" target="_blank" class="text-cyan-400 hover:underline">Política de Privacidad y RGPD</a>.
                    </span>
                </label>
                @error('rgpd_accepted') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-cyan-400 to-teal-400 hover:from-cyan-300 hover:to-teal-300 text-slate-950 font-bold text-xs shadow-lg shadow-cyan-500/20 transition">
                Crear Mi Cuenta
            </button>
        </form>

        <div class="pt-4 border-t border-slate-800 text-center text-xs text-slate-400">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-cyan-400 hover:underline font-bold ml-1">Inicia sesión</a>
        </div>
    </div>
</div>
@endsection
