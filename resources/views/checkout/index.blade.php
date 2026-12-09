@extends('layouts.app')

@section('title', 'Finalizar Compra — FORGE 3D')
@section('meta_description', 'Tramitación de pedido y emisión de albarán técnico.')

@section('content')
<div class="border-b border-[#E2DDD6] bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex items-center space-x-2 font-mono text-xs text-[#6B6862] mb-2">
            <a href="{{ route('home') }}" class="hover:text-[#171614]">INICIO</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-[#171614]">CESTA</a>
            <span>/</span>
            <span class="text-[#D9531E] font-bold">CHECKOUT</span>
        </nav>
        <h1 class="text-3xl font-bold text-[#171614] tracking-tight">Expedición y Abono</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Shipping & Payment Form -->
            <div class="lg:col-span-7 space-y-8">
                <!-- 1. Datos de Entrega -->
                <div class="bg-white border border-[#171614] p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                        <span class="font-mono text-xs font-bold text-[#171614] uppercase">// SECCIÓN 01: DESTINATARIO Y DOMICILIO</span>
                        <span class="font-mono text-[11px] text-[#D9531E]">* REQUERIDO</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Nombre Completo o Empresa *</label>
                            <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            @error('customer_name') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_email" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Email de Facturación *</label>
                            <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', $user->email ?? '') }}" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            @error('customer_email') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Teléfono Móvil (Avisos GLS) *</label>
                            <input type="tel" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $user->phone ?? '') }}" required placeholder="+34 600 000 000" class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            @error('customer_phone') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Dirección de Entrega *</label>
                            <input type="text" id="shipping_address" name="shipping_address" value="{{ old('shipping_address', $user->address ?? '') }}" required placeholder="Calle, número, piso o polígono/nave..." class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            @error('shipping_address') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="shipping_city" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Ciudad *</label>
                            <input type="text" id="shipping_city" name="shipping_city" value="{{ old('shipping_city', $user->city ?? '') }}" required class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            @error('shipping_city') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="shipping_postal_code" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Código Postal *</label>
                            <input type="text" id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code ?? '') }}" required placeholder="28001" class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">
                            @error('shipping_postal_code') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="notes" class="block font-mono text-xs font-bold text-[#171614] uppercase mb-1">Notas de Taller o Reparto (Opcional)</label>
                            <textarea id="notes" name="notes" rows="2" placeholder="Indicaciones para el transportista o recepcionista..." class="w-full bg-[#F9F8F6] border border-[#E2DDD6] focus:border-[#171614] p-2.5 text-xs font-mono text-[#171614] focus:outline-none transition">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 2. Pasarela de Pago -->
                <div class="bg-white border border-[#171614] p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between pb-3 border-b border-[#171614]">
                        <span class="font-mono text-xs font-bold text-[#171614] uppercase">// SECCIÓN 02: MEDIO DE PAGO SEGURO</span>
                        <span class="badge-technical bg-[#171614] text-white">SSL CIFRADO</span>
                    </div>

                    <div class="space-y-3 font-mono text-xs">
                        <!-- Tarjeta Simulada -->
                        <label class="block p-4 border border-[#171614] bg-[#F9F8F6] cursor-pointer">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="tarjeta_simulada" checked class="text-[#D9531E] focus:ring-[#D9531E]" onchange="togglePaymentTabs('card')">
                                    <span class="font-bold text-[#171614]">TARJETA BANCARIA (SIMULACIÓN PASARELA)</span>
                                </div>
                                <span class="text-[#6B6862]">VISA / MASTERCARD</span>
                            </div>

                            <div id="card-details" class="mt-4 pt-4 border-t border-[#E2DDD6] space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] text-[#6B6862]">Datos demo de entorno seguro:</span>
                                    <button type="button" onclick="fillTestCard()" class="text-[11px] font-bold text-[#D9531E] underline">
                                        ⚡ Auto-rellenar demo
                                    </button>
                                </div>

                                <div>
                                    <label class="block text-[10px] text-[#6B6862] uppercase mb-1">Número de tarjeta</label>
                                    <input type="text" id="demo_card_number" value="4532 8921 7362 9014" class="w-full bg-white border border-[#E2DDD6] p-2 font-mono text-xs text-[#171614] focus:outline-none focus:border-[#171614]">
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] text-[#6B6862] uppercase mb-1">Caducidad</label>
                                        <input type="text" id="demo_card_exp" value="08/29" class="w-full bg-white border border-[#E2DDD6] p-2 font-mono text-xs text-[#171614] focus:outline-none focus:border-[#171614]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] text-[#6B6862] uppercase mb-1">CVC</label>
                                        <input type="text" id="demo_card_cvc" value="842" class="w-full bg-white border border-[#E2DDD6] p-2 font-mono text-xs text-[#171614] focus:outline-none focus:border-[#171614]">
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Bizum Simulado -->
                        <label class="block p-4 border border-[#E2DDD6] bg-white cursor-pointer hover:border-[#171614]">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="bizum_simulado" class="text-[#D9531E] focus:ring-[#D9531E]" onchange="togglePaymentTabs('bizum')">
                                    <span class="font-bold text-[#171614]">BIZUM INSTANTÁNEO</span>
                                </div>
                                <span class="text-[#D9531E] font-bold">24/7</span>
                            </div>
                            <div id="bizum-details" class="hidden mt-3 pt-3 border-t border-[#E2DDD6] text-xs text-[#6B6862]">
                                Validación inmediata usando el teléfono introducido en el formulario de envío.
                            </div>
                        </label>

                        <!-- Contra Reembolso -->
                        <label class="block p-4 border border-[#E2DDD6] bg-white cursor-pointer hover:border-[#171614]">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <input type="radio" name="payment_method" value="contra_reembolso" class="text-[#D9531E] focus:ring-[#D9531E]" onchange="togglePaymentTabs('cod')">
                                    <span class="font-bold text-[#171614]">CONTRA REEMBOLSO (+2,00 € TASA AGENCIA)</span>
                                </div>
                                <span class="text-[#6B6862]">PAGO EN ENTREGA</span>
                            </div>
                            <div id="cod-details" class="hidden mt-3 pt-3 border-t border-[#E2DDD6] text-xs text-[#6B6862]">
                                Se abonará el total en metálico directamente al repartidor en el momento de la entrega.
                            </div>
                        </label>
                    </div>

                    <!-- RGPD Checkbox -->
                    <div class="pt-4 border-t border-[#E2DDD6]">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="rgpd_accepted" value="1" required class="mt-0.5 border-[#171614] text-[#D9531E] focus:ring-[#D9531E]">
                            <span class="font-mono text-xs text-[#6B6862]">
                                He leído y acepto la <a href="{{ route('legal.privacy') }}" target="_blank" class="text-[#171614] font-bold underline">Política de Privacidad (RGPD)</a> y los <a href="{{ route('legal.terms') }}" target="_blank" class="text-[#171614] font-bold underline">Términos de Compra del Taller</a>.
                            </span>
                        </label>
                        @error('rgpd_accepted') <p class="text-[#D9531E] font-mono text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary Sidebar -->
            <div class="lg:col-span-5 bg-white border border-[#171614] p-6 space-y-6 lg:sticky lg:top-28">
                <div class="font-mono text-xs font-bold text-[#171614] uppercase pb-3 border-b border-[#171614]">
                    // ALBARÁN PREVIO DE COMPRA
                </div>

                <!-- Items mini list -->
                <div class="divide-y divide-[#E2DDD6] max-h-72 overflow-y-auto pr-1 font-mono">
                    @foreach($cart as $item)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-3">
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-10 h-10 object-cover bg-[#F2EFEB] border border-[#E2DDD6]">
                                <div>
                                    <div class="font-bold text-[#171614] truncate max-w-[170px]">{{ $item['name'] }}</div>
                                    <div class="text-[11px] text-[#6B6862]">{{ $item['quantity'] }} uds · {{ $item['color'] }}</div>
                                </div>
                            </div>
                            <span class="font-bold text-[#171614]">{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} €</span>
                        </div>
                    @endforeach
                </div>

                <!-- Financial Breakdown -->
                <div class="pt-4 border-t border-[#171614] space-y-2 font-mono text-xs">
                    <div class="flex justify-between text-[#6B6862]">
                        <span>BASE:</span>
                        <span class="text-[#171614]">{{ number_format($subtotal / 1.21, 2, ',', '.') }} €</span>
                    </div>
                    <div class="flex justify-between text-[#6B6862]">
                        <span>PORTES:</span>
                        <span id="shipping-display" class="text-[#171614] font-bold">{{ $shippingCost == 0 ? '0,00 € (GRATIS)' : number_format($shippingCost, 2, ',', '.') . ' €' }}</span>
                    </div>
                    <div class="flex justify-between text-[#6B6862]">
                        <span>IVA (21%):</span>
                        <span class="text-[#171614]">{{ number_format($subtotal - ($subtotal / 1.21), 2, ',', '.') }} €</span>
                    </div>

                    <div class="pt-3 border-t border-[#171614] flex justify-between items-baseline">
                        <span class="text-sm font-bold text-[#171614]">TOTAL DEFINITIVO:</span>
                        <span class="text-2xl font-bold text-[#D9531E]" id="total-display">{{ number_format($total, 2, ',', '.') }} €</span>
                    </div>
                </div>

                <button type="submit" id="pay-submit-btn" class="w-full btn-rust text-xs font-mono py-4">
                    <span>CONFIRMAR Y EMITIR PEDIDO</span>
                    <span>&rarr;</span>
                </button>

                <p class="font-mono text-center text-[10px] text-[#6B6862]">
                    Al confirmar, el stock físico se decrementa en la base de datos y se expide orden de preparación inmediata.
                </p>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function togglePaymentTabs(type) {
        document.getElementById('card-details').classList.toggle('hidden', type !== 'card');
        document.getElementById('bizum-details').classList.toggle('hidden', type !== 'bizum');
        document.getElementById('cod-details').classList.toggle('hidden', type !== 'cod');

        const baseTotal = {{ $total }};
        const totalDisplay = document.getElementById('total-display');
        const shippingDisplay = document.getElementById('shipping-display');

        if (type === 'cod') {
            const newTotal = baseTotal + 2.00;
            totalDisplay.innerText = newTotal.toFixed(2).replace('.', ',') + ' €';
            shippingDisplay.innerText = '{{ $shippingCost == 0 ? "Gratis + 2,00 € recargo" : number_format($shippingCost + 2.00, 2, ",", ".") . " €" }}';
        } else {
            totalDisplay.innerText = baseTotal.toFixed(2).replace('.', ',') + ' €';
            shippingDisplay.innerText = '{{ $shippingCost == 0 ? "0,00 € (GRATIS)" : number_format($shippingCost, 2, ",", ".") . " €" }}';
        }
    }

    function fillTestCard() {
        document.getElementById('demo_card_number').value = '4532 8841 9023 5512';
        document.getElementById('demo_card_exp').value = '11/29';
        document.getElementById('demo_card_cvc').value = '994';
    }
</script>
@endpush
@endsection
