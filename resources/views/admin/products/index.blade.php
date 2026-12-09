@extends('layouts.admin')

@section('title', 'Gestión de Productos 3D - Admin Forge3D')
@section('page_title', 'Catálogo de Productos y Control de Stock')

@section('admin_content')
<div class="space-y-6">
    <!-- Header with Filters & Add Button -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-2 max-w-xl w-full">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre..." class="bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
            
            <select name="category_id" class="bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                <option value="">Todas las Categorías</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="material" class="bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
                <option value="">Todos los Materiales</option>
                <option value="PLA" {{ request('material') === 'PLA' ? 'selected' : '' }}>PLA</option>
                <option value="PETG" {{ request('material') === 'PETG' ? 'selected' : '' }}>PETG</option>
                <option value="Resina" {{ request('material') === 'Resina' ? 'selected' : '' }}>Resina</option>
                <option value="TPU" {{ request('material') === 'TPU' ? 'selected' : '' }}>TPU</option>
            </select>

            <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition">
                Filtrar
            </button>
            @if(request()->hasAny(['q', 'category_id', 'material']))
                <a href="{{ route('admin.products.index') }}" class="text-xs text-cyan-400 hover:underline">Limpiar</a>
            @endif
        </form>

        <a href="{{ route('admin.products.create') }}" class="px-4 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs shrink-0 transition flex items-center space-x-1.5 shadow-md shadow-cyan-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Nuevo Producto</span>
        </a>
    </div>

    <!-- Products Table -->
    <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-900/80 text-slate-400 border-b border-slate-800 font-mono text-[10px] uppercase">
                        <th class="py-3 px-4">Pieza</th>
                        <th class="py-3 px-4">Categoría</th>
                        <th class="py-3 px-4">Material</th>
                        <th class="py-3 px-4">Precio</th>
                        <th class="py-3 px-4">Stock en Taller</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-10 h-10 rounded-lg object-cover bg-slate-900 border border-slate-800 shrink-0">
                                    <div>
                                        <div class="font-bold text-white max-w-xs truncate">{{ $prod->name }}</div>
                                        <div class="text-[10px] text-slate-500 font-mono">{{ $prod->layer_height }} • {{ $prod->infill_percentage }}% infill</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-300 font-medium">{{ $prod->category->name }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-900 text-cyan-400 border border-slate-700">
                                    {{ $prod->material }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-white">{{ $prod->formatted_price }}</td>
                            
                            <!-- Inline Stock Editor -->
                            <td class="py-3 px-4">
                                <form action="{{ route('admin.products.stock', $prod->id) }}" method="POST" class="flex items-center space-x-1.5">
                                    @csrf
                                    <input type="number" name="stock" value="{{ $prod->stock }}" min="0" class="w-16 bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-center font-bold font-mono text-xs text-white focus:outline-none focus:border-cyan-500">
                                    <button type="submit" class="px-2 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-cyan-400 font-semibold text-[10px] border border-slate-700" title="Guardar stock">
                                        ✓
                                    </button>
                                </form>
                            </td>

                            <td class="py-3 px-4">
                                @if($prod->is_active)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-950 text-emerald-400 border border-emerald-500/30">Activo</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-900 text-slate-500 border border-slate-800">Oculto</span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300">Editar</a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar este producto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500 text-xs">No hay productos que coincidan con la búsqueda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-800">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
