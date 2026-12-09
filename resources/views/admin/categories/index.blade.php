@extends('layouts.admin')

@section('title', 'Gestión de Categorías - Admin Forge3D')
@section('page_title', 'Categorías del Catálogo')

@section('admin_content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Categories List Table -->
    <div class="lg:col-span-7 glass-panel rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <div class="p-5 border-b border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-bold text-white font-heading">Categorías Activas ({{ count($categories) }})</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-900/80 text-slate-400 border-b border-slate-800 font-mono text-[10px] uppercase">
                        <th class="py-3 px-4">Nombre & Slug</th>
                        <th class="py-3 px-4">Icono</th>
                        <th class="py-3 px-4">Piezas</th>
                        <th class="py-3 px-4 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($categories as $cat)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-white">{{ $cat->name }}</div>
                                <div class="text-[10px] text-slate-500 font-mono">{{ $cat->slug }}</div>
                            </td>
                            <td class="py-3 px-4 text-cyan-400 font-mono">{{ $cat->icon }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono bg-slate-900 text-slate-300 border border-slate-700">
                                    {{ $cat->products_count }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría? Las piezas asociadas también se desvincularán.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-500 text-xs">No hay categorías configuradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Category Form -->
    <div class="lg:col-span-5 glass-panel rounded-2xl p-6 border border-slate-800 space-y-5 shadow-xl">
        <h3 class="text-sm font-bold text-white font-heading pb-3 border-b border-slate-800 flex items-center space-x-2">
            <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
            <span>Añadir Nueva Categoría</span>
        </h3>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-300 mb-1">Nombre de la Categoría *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ej: Herramientas & Taller" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                @error('name') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-300 mb-1">Descripción</label>
                <textarea id="description" name="description" rows="2" placeholder="Breve resumen de los tipos de pieza..." class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-cyan-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="icon" class="block text-xs font-semibold text-slate-300 mb-1">Identificador de Icono</label>
                <select id="icon" name="icon" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                    <option value="sparkles">sparkles (Decoración / Arte)</option>
                    <option value="gamepad">gamepad (Gaming / Setups)</option>
                    <option value="wrench">wrench (Repuestos / Mecánica)</option>
                    <option value="archive-box">archive-box (Organizadores / Oficina)</option>
                    <option value="shield-check">shield-check (Miniaturas / Cosplay)</option>
                </select>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs transition shadow-md shadow-cyan-500/20">
                Guardar Categoría
            </button>
        </form>
    </div>
</div>
@endsection
