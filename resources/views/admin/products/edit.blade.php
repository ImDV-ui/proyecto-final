@extends('layouts.admin')

@section('title', 'Editar ' . $product->name . ' - Admin Forge3D')
@section('page_title', 'Editar Producto')

@section('admin_content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="text-xs text-cyan-400 hover:underline flex items-center">
            &larr; <span class="ml-1">Volver al listado</span>
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="glass-panel rounded-2xl p-6 sm:p-8 border border-slate-800 space-y-6 shadow-2xl">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-semibold text-slate-300 mb-1">Nombre de la Pieza *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                @error('name') <p class="text-rose-400 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="block text-xs font-semibold text-slate-300 mb-1">Categoría *</label>
                <select id="category_id" name="category_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="material" class="block text-xs font-semibold text-slate-300 mb-1">Material *</label>
                <select id="material" name="material" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
                    @foreach($materials as $mat)
                        <option value="{{ $mat }}" {{ old('material', $product->material) == $mat ? 'selected' : '' }}>{{ $mat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-semibold text-slate-300 mb-1">Descripción *</label>
                <textarea id="description" name="description" rows="3" required class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-cyan-500 transition">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label for="price" class="block text-xs font-semibold text-slate-300 mb-1">Precio (€) *</label>
                <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="stock" class="block text-xs font-semibold text-slate-300 mb-1">Stock en Taller *</label>
                <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="colors_input" class="block text-xs font-semibold text-slate-300 mb-1">Colores (separados por coma)</label>
                <input type="text" id="colors_input" name="colors_input" value="{{ old('colors_input', is_array($product->colors) ? implode(', ', $product->colors) : '') }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="dimensions" class="block text-xs font-semibold text-slate-300 mb-1">Dimensiones</label>
                <input type="text" id="dimensions" name="dimensions" value="{{ old('dimensions', $product->dimensions) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="weight_grams" class="block text-xs font-semibold text-slate-300 mb-1">Peso (gramos)</label>
                <input type="number" min="0" id="weight_grams" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="infill_percentage" class="block text-xs font-semibold text-slate-300 mb-1">Relleno (%)</label>
                <input type="number" min="10" max="100" id="infill_percentage" name="infill_percentage" value="{{ old('infill_percentage', $product->infill_percentage) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="layer_height" class="block text-xs font-semibold text-slate-300 mb-1">Altura de Capa</label>
                <input type="text" id="layer_height" name="layer_height" value="{{ old('layer_height', $product->layer_height) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div>
                <label for="image_url" class="block text-xs font-semibold text-slate-300 mb-1">URL de Imagen</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $product->image_url) }}" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-cyan-500 transition">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-300 mb-1">Cambiar Imagen (Subir Archivo)</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-cyan-400 hover:file:bg-slate-700">
            </div>

            <div class="sm:col-span-2 flex items-center space-x-6 pt-2">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500">
                    <span class="text-xs text-slate-300">Destacado en Home</span>
                </label>

                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500">
                    <span class="text-xs text-slate-300">Visible en Tienda</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end space-x-3">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs shadow-md shadow-cyan-500/20 transition">
                Guardar Modificaciones
            </button>
        </div>
    </form>
</div>
@endsection
