@extends('layouts.app')

@section('title', 'Política de Privacidad y Protección de Datos (RGPD) - Forge3D')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="glass-panel rounded-2xl p-8 sm:p-12 border border-slate-800 space-y-8 bg-slate-900/80">
        <div class="border-b border-slate-800 pb-6">
            <span class="text-xs font-mono font-bold text-cyan-400 uppercase tracking-widest">Cumplimiento Legal Europeo</span>
            <h1 class="text-3xl font-extrabold text-white font-heading mt-2">Política de Privacidad y Protección de Datos (RGPD)</h1>
            <p class="text-xs text-slate-400 mt-2">Última actualización: {{ date('d/m/Y') }} • En conformidad con el Reglamento (UE) 2016/679 (RGPD) y la Ley Orgánica 3/2018 (LOPDGDD).</p>
        </div>

        <div class="space-y-6 text-xs sm:text-sm text-slate-300 leading-relaxed">
            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">1. Responsable del Tratamiento</h2>
                <p>El responsable del tratamiento de los datos recogidos en esta plataforma web es <strong>Forge3D Technologies</strong> (Proyecto Web E-Commerce «finalproject»), con domicilio a efectos de contacto en Calle Industria 42, Polígono Tecnológico, 28034 Madrid (España), y correo de atención al usuario: <code class="text-cyan-400">privacidad@forge3d.com</code>.</p>
            </section>

            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">2. Finalidad del Tratamiento de Datos</h2>
                <p>Tratamos la información que nos facilitan las personas interesadas con los siguientes propósitos:</p>
                <ul class="list-disc pl-5 space-y-1 text-slate-400">
                    <li>Gestionar la creación y administración de cuentas de usuario en la plataforma.</li>
                    <li>Procesar, preparar, imprimir y enviar los pedidos de productos estándar de catálogo.</li>
                    <li>Evaluar la viabilidad técnica de los modelos 3D (.STL, .OBJ, .STEP) subidos por el cliente y remitir el presupuesto personalizado correspondiente.</li>
                    <li>Mantener la trazabilidad y emitir comprobantes de compra de pedidos y encargos a medida.</li>
                </ul>
            </section>

            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">3. Legitimación para el Tratamiento</h2>
                <p>La base legal para el tratamiento de tus datos es:</p>
                <ul class="list-disc pl-5 space-y-1 text-slate-400">
                    <li><strong>Ejecución del contrato de compraventa y prestación del servicio:</strong> Necesario para gestionar los pedidos, presupuestar piezas y efectuar las entregas.</li>
                    <li><strong>Consentimiento explícito del interesado:</strong> Otorgado al marcar la casilla de verificación obligatoria en el registro y en el checkout.</li>
                </ul>
            </section>

            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">4. Conservación de los Datos y Archivos 3D</h2>
                <p>Los datos personales se conservarán mientras se mantenga la relación comercial o durante los años necesarios para cumplir con las obligaciones legales aplicables. Los archivos 3D subidos en los encargos a medida se almacenan con cifrado en nuestro servidor seguro y son utilizados exclusivamente para la presupuestación y fabricación de la pieza solicitada.</p>
            </section>

            <section class="space-y-2">
                <h2 class="text-base font-bold text-white font-heading">5. Derechos del Usuario (ARCO / RGPD) y Derecho al Olvido</h2>
                <p>Cualquier persona tiene derecho a obtener confirmación sobre si en Forge3D estamos tratando datos personales que le conciernen o no. Tienes derecho a:</p>
                <ul class="list-disc pl-5 space-y-1 text-slate-400">
                    <li>Acceder a tus datos personales.</li>
                    <li>Solicitar la rectificación de los datos inexactos.</li>
                    <li><strong>Derecho de Supresión (Derecho al Olvido):</strong> Puedes solicitar o ejecutar tú mismo el borrado permanente e instantáneo de tu cuenta y todos tus datos personales asociados desde la sección "Zona de Peligro" de tu <a href="{{ route('profile.show') }}" class="text-cyan-400 hover:underline">Perfil de Usuario</a>.</li>
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection
