@extends('layouts.app')

@section('title', 'Términos de Servicio y Tolerancias 3D - Forge3D')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="glass-panel rounded-2xl p-8 sm:p-12 border border-slate-800 space-y-8 bg-slate-900/80">
        <div class="border-b border-slate-800 pb-6">
            <span class="text-xs font-mono font-bold text-cyan-400 uppercase tracking-widest">Condiciones Comerciales</span>
            <h1 class="text-3xl font-extrabold text-white font-heading mt-2">Términos de Servicio y Especificaciones de Fabricación</h1>
            <p class="text-xs text-slate-400 mt-2">Condiciones generales de compraventa y prestación del servicio de fabricación aditiva.</p>
        </div>

        <div class="space-y-6 text-xs sm:text-sm text-slate-300 leading-relaxed">
            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">1. Características de la Fabricación Aditiva</h2>
                <p>La tecnología de impresión 3D (FDM / FFF y SLA en resina) fabrica las piezas capa a capa. Por la propia naturaleza del proceso productivo, pueden apreciarse líneas de capa o marcas mínimas de soportes que forman parte intrínseca de la fabricación aditiva y no constituyen defecto de fabricación.</p>
            </section>

            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">2. Tolerancias Dimensionales</h2>
                <p>Nuestras máquinas están calibradas para ofrecer una tolerancia mecánica de <strong>±0.12 mm a ±0.20 mm</strong> en filamentos FDM (PLA, PETG, TPU) y de <strong>±0.05 mm</strong> en resina fotosensible de alta resolución 8K.</p>
            </section>

            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">3. Encargos a Medida y Presupuestos</h2>
                <p>Los presupuestos asignados por el administrador a través del panel tienen una validez de 30 días naturales. Una vez aceptado y abonado el encargo personalizado, comienza la fabricación y no se admitirá cancelación salvo inviabilidad técnica sobrevenida acreditada por nuestro taller, en cuyo caso se devolverá el 100% del importe.</p>
            </section>

            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">4. Propiedad Intelectual de los Archivos 3D</h2>
                <p>El cliente declara y garantiza que posee los derechos de propiedad intelectual o las licencias pertinentes (Creative Commons, open source o licencia comercial) sobre los archivos 3D facilitados para su impresión.</p>
            </section>
        </div>
    </div>
</div>
@endsection
