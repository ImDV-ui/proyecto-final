@extends('layouts.admin')

@section('title', 'Nuevo Producto 3D - Admin Forge3D')
@section('page_title', 'Añadir Nuevo Producto al Catálogo')

@section('admin_content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="text-xs text-cyan-400 hover:underline flex items-center">
            &larr; <span class="ml-1">Volver a la lista de productos</span>
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="glass-panel rounded-2xl p-6 sm:p-8 border border-slate-800 space-y-6 shadow-2xl">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-semibold text-slate-300 mb-1">Nombre de la Pieza *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ej: Soporte Articulado para Auriculares Pro" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                @error('name') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="block text-xs font-semibold text-slate-300 mb-1">Categoría *</label>
                <select id="category_id" name="category_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="material" class="block text-xs font-semibold text-slate-300 mb-1">Material de Fabricación *</label>
                <select id="material" name="material" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    @foreach($materials as $mat)
                        <option value="{{ $mat }}" {{ old('material') == $mat ? 'selected' : '' }}>{{ $mat }}</option>
                    @endforeach
                </select>
                @error('material') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-semibold text-slate-300 mb-1">Descripción del Producto *</label>
                <textarea id="description" name="description" rows="3" required placeholder="Detalla su diseño, acabados, compatibilidades y fijación..." class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-cyan-500 transition">{{ old('description') }}</textarea>
                @error('description') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="price" class="block text-xs font-semibold text-slate-300 mb-1">Precio (€) *</label>
                <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', '15.00') }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                @error('price') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="stock" class="block text-xs font-semibold text-slate-300 mb-1">Stock Inicial *</label>
                <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', '10') }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                @error('stock') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="colors_input" class="block text-xs font-semibold text-slate-300 mb-1">Colores Disponibles (separados por coma)</label>
                <input type="text" id="colors_input" name="colors_input" value="{{ old('colors_input', 'Negro Mate, Blanco Ártico, Gris Titanio') }}" placeholder="Negro, Blanco, Azul..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="dimensions" class="block text-xs font-semibold text-slate-300 mb-1">Dimensiones (X x Y x Z en mm)</label>
                <input type="text" id="dimensions" name="dimensions" value="{{ old('dimensions', '120 x 80 x 140 mm') }}" placeholder="120 x 80 x 140 mm" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="weight_grams" class="block text-xs font-semibold text-slate-300 mb-1">Peso Estimado (gramos)</label>
                <input type="number" min="0" id="weight_grams" name="weight_grams" value="{{ old('weight_grams', '150') }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="infill_percentage" class="block text-xs font-semibold text-slate-300 mb-1">Porcentaje de Relleno (%)</label>
                <input type="number" min="10" max="100" id="infill_percentage" name="infill_percentage" value="{{ old('infill_percentage', '25') }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="layer_height" class="block text-xs font-semibold text-slate-300 mb-1">Altura de Capa (mm)</label>
                <input type="text" id="layer_height" name="layer_height" value="{{ old('layer_height', '0.16 mm') }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="image_url" class="block text-xs font-semibold text-slate-300 mb-1">URL de Imagen Principal (o subir archivo)</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url') }}" placeholder="https://..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-300 mb-1">Subir Archivo de Imagen desde el Dispositivo</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-cyan-400 hover:file:bg-slate-700">
            </div>

            <div class="sm:col-span-2 flex items-center space-x-6 pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500">
                    <span class="text-xs text-slate-300">Destacar en Página Principal</span>
                </label>

                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500">
                    <span class="text-xs text-slate-300">Publicado / Visible en Catálogo</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end space-x-3">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs shadow-md shadow-cyan-500/20 transition">
                Crear Producto
            </button>
        </div>
    </form>
</div>
@endsection
