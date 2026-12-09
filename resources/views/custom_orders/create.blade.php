@extends('layouts.app')

@section('title', 'Solicitud de Encargo 3D a Medida — FORGE 3D')
@section('meta_description', 'Envía tu modelo 3D (.STL, .OBJ, .STEP) o plano técnico para recibir valoración y presupuesto formal de taller en 24h.')

@section('content')
<div class="border-b border-[#E2DDD6] bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center space-x-2 font-mono text-xs text-[#6B6862] mb-2">
            <a href="{{ route('home') }}" class="hover:text-[#171614]">INICIO</a>
            <span>/</span>
            <span class="text-[#D9531E] font-bold">ENCARGO A MEDIDA</span>
        </div>
        <div class="flex items-center space-x-2">
            <span class="badge-technical badge-rust">PROTOCOLO DE TALLER</span>
            <span class="font-mono text-xs text-[#6B6862]">REVISIÓN DE ARCHIVOS BAJO DEMANDA</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-bold text-[#171614] tracking-tight mt-2">Petición de Fabricación Personalizada</h1>
        <p class="text-xs sm:text-sm text-[#6B6862] mt-1 max-w-2xl leading-relaxed">
            Adjunta tus archivos <strong class="text-[#171614] font-mono">.STL</strong>, <strong class="text-[#171614] font-mono">.OBJ</strong> o <strong class="text-[#171614] font-mono">.STEP</strong>. Los ingenieros de taller evaluarán orientación de capas, tiempo de extrusión y material idóneo antes de fijar el importe final.
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- 5-Steps Process Strip Editorial -->
    <div class="bg-white border border-[#171614] p-4 mb-8 grid grid-cols-2 sm:grid-cols-5 gap-2 text-center font-mono text-[11px]">
        <div class="p-2 bg-[#171614] text-white font-bold">01. SOLICITUD</div>
        <div class="p-2 bg-[#F9F8F6] border border-[#E2DDD6] text-[#6B6862]">02. REVISIÓN</div>
        <div class="p-2 bg-[#F9F8F6] border border-[#E2DDD6] text-[#6B6862]">03. PAGO</div>
        <div class="p-2 bg-[#F9F8F6] border border-[#E2DDD6] text-[#6B6862]">04. IMPRESIÓN</div>
        <div class="p-2 bg-[#F9F8F6] border border-[#E2DDD6] text-[#6B6862] col-span-2 sm:col-span-1">05. EXPEDICIÓN</div>
    </div>

    <!-- Form -->
    <form action="{{ route('custom_order.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- 1. Especificaciones de la Pieza -->
        <div class="bg-white border border-[#171614] p-6 sm:p-8 space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                <span class="font-mono text-xs font-bold text-[#171614] uppercase">// SECCIÓN 01: PARÁMETROS GEOMÉTRICOS</span>
                <span class="font-mono text-[11px] text-[#D9531E]">* CAMPOS OBLIGATORIOS</span>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="title" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Nombre o Referencia de la Pieza *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Ej: Soporte de sensor óptico para perfil de aluminio 2020" class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                    @error('title') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Descripción Funcional y Esfuerzos Previstos *</label>
                    <textarea id="description" name="description" rows="3" required placeholder="Describe si la pieza estará en contacto con calor, rayos UV, agua, grasa o sufrirá tracción/fricción mecánica..." class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">{{ old('description') }}</textarea>
                    @error('description') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="material" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Material Sugerido *</label>
                        <select id="material" name="material" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            <option value="PLA" {{ old('material') == 'PLA' ? 'selected' : '' }}>PLA / PLA+ (Decorativo y soporte estático)</option>
                            <option value="PETG" {{ old('material', 'PETG') == 'PETG' ? 'selected' : '' }}>PETG Técnico (Químico y mecánico)</option>
                            <option value="Resina" {{ old('material') == 'Resina' ? 'selected' : '' }}>Resina UV 8K (Micrométrica / Figuras)</option>
                            <option value="TPU" {{ old('material') == 'TPU' ? 'selected' : '' }}>TPU 95A (Elastómero amortiguador flexible)</option>
                            <option value="ABS" {{ old('material') == 'ABS' ? 'selected' : '' }}>ABS / ASA (Térmico y exterior)</option>
                            <option value="Indiferente" {{ old('material') == 'Indiferente' ? 'selected' : '' }}>Recomendación técnica por el taller</option>
                        </select>
                    </div>

                    <div>
                        <label for="color" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Acabado / Color Deseado *</label>
                        <input type="text" id="color" name="color" value="{{ old('color', 'Negro') }}" required placeholder="Ej: Negro Mate, Gris Industrial, Naranja Óxido..." class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="approx_dimensions" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Cotas Aprox. (X·Y·Z mm)</label>
                        <input type="text" id="approx_dimensions" name="approx_dimensions" value="{{ old('approx_dimensions') }}" placeholder="Ej: 120 x 85 x 45 mm" class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                    </div>

                    <div>
                        <label for="infill_percentage" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Densidad Infill (%) *</label>
                        <select id="infill_percentage" name="infill_percentage" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            <option value="15" {{ old('infill_percentage') == '15' ? 'selected' : '' }}>15% — Relleno ligero de muestra</option>
                            <option value="30" {{ old('infill_percentage', '30') == '30' ? 'selected' : '' }}>30% — Estándar recomendado</option>
                            <option value="60" {{ old('infill_percentage') == '60' ? 'selected' : '' }}>60% — Esfuerzo mecánico severo</option>
                            <option value="100" {{ old('infill_percentage') == '100' ? 'selected' : '' }}>100% — Macizo estructural completo</option>
                        </select>
                    </div>

                    <div>
                        <label for="layer_height" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Altura de Capa *</label>
                        <select id="layer_height" name="layer_height" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            <option value="0.05 mm (Ultra Resina)" {{ old('layer_height') == '0.05 mm (Ultra Resina)' ? 'selected' : '' }}>0.05 mm — Alta Definición SLA</option>
                            <option value="0.12 mm (Alta Precisión)" {{ old('layer_height') == '0.12 mm (Alta Precisión)' ? 'selected' : '' }}>0.12 mm — Precisión fina FDM</option>
                            <option value="0.20 mm (Estándar)" {{ old('layer_height', '0.20 mm (Estándar)') == '0.20 mm (Estándar)' ? 'selected' : '' }}>0.20 mm — Estándar equilibrado</option>
                            <option value="0.28 mm (Prototipado)" {{ old('layer_height') == '0.28 mm (Prototipado)' ? 'selected' : '' }}>0.28 mm — Prototipo rápido</option>
                        </select>
                    </div>
                </div>

                <!-- File Upload Box Technical -->
                <div class="pt-2">
                    <label class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Archivo de Geometría (.STL, .OBJ, .STEP, .3MF, .ZIP)</label>
                    <div class="p-6 border-2 border-dashed border-[#171614] bg-[#F9F8F6] text-center space-y-2">
                        <input id="file" name="file" type="file" class="font-mono text-xs text-[#171614] file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-mono file:font-bold file:bg-[#171614] file:text-white hover:file:bg-[#D9531E] file:cursor-pointer">
                        <p class="font-mono text-[11px] text-[#6B6862]">Límite por fichero: 25MB. Si dispones de ensamblajes múltiples comprímelos en un .ZIP.</p>
                    </div>
                    @error('file') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- 2. Dirección de Envío y Contacto -->
        <div class="bg-white border border-[#171614] p-6 sm:p-8 space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                <span class="font-mono text-xs font-bold text-[#171614] uppercase">// SECCIÓN 02: DESTINO LOGÍSTICO</span>
                <span class="font-mono text-[11px] text-[#6B6862]">CÁLCULO DE PORTES</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="shipping_phone" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Teléfono Móvil *</label>
                    <input type="tel" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone', $user->phone ?? '') }}" required placeholder="+34 600 000 000" class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                </div>

                <div>
                    <label for="shipping_postal_code" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Código Postal *</label>
                    <input type="text" id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code ?? '') }}" required placeholder="28001" class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                </div>

                <div class="sm:col-span-2">
                    <label for="shipping_address" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Dirección de Entrega *</label>
                    <input type="text" id="shipping_address" name="shipping_address" value="{{ old('shipping_address', $user->address ?? '') }}" required placeholder="Calle / Polígono, número, piso o nave..." class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                </div>

                <div>
                    <label for="shipping_city" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Ciudad / Municipio *</label>
                    <input type="text" id="shipping_city" name="shipping_city" value="{{ old('shipping_city', $user->city ?? '') }}" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                </div>
            </div>
        </div>

        <div class="text-center pt-2 space-y-3">
            <button type="submit" class="w-full sm:w-auto btn-rust text-sm font-mono uppercase px-10 py-4">
                <span>ENVIAR ARCHIVO Y DATOS AL TALLER</span>
                <span>&rarr;</span>
            </button>
            <p class="font-mono text-[11px] text-[#6B6862]">
                Sin compromiso ni cargos inmediatos. El taller te enviará la valoración desglosada a tu panel de cliente.
            </p>
        </div>
    </form>
</div>
@endsection
