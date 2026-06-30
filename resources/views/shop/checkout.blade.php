@extends('layouts.app')

@section('title', 'Finalizar Compra')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
    
    <!-- Page Header -->
    <div class="mb-10">
        <a href="{{ route('cart.index') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 mb-3">
            <i class="fa-solid fa-arrow-left"></i> VOLVER AL CARRITO
        </a>
        <h1 class="text-3xl font-black tracking-tight text-white flex items-center gap-2">
            <i class="fa-solid fa-credit-card text-cyan-400"></i> FINALIZAR COMPRA
        </h1>
        <p class="text-xs text-slate-400 mt-1">Completa los datos de envío para concretar tu pedido de artículos deportivos</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Checkout Form (Col Span 2) -->
        <div class="lg:col-span-2">
            <div class="glass-panel rounded-3xl p-8 shadow-2xl relative overflow-hidden neon-border-glow">
                
                <div class="border-b border-indigo-950/40 pb-4 mb-6">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-truck text-indigo-400 text-sm"></i> Información de Envío y Facturación
                    </h2>
                </div>

                <form id="checkout-form" action="{{ route('shop.process-checkout') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Address Input -->
                    <div class="space-y-2">
                        <label for="address" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Dirección Completa de Envío</label>
                        <div class="relative">
                            <span class="absolute top-3 left-3.5 text-slate-500">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <textarea name="address" id="address" rows="3"
                                class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                                placeholder="Indica calle, número, departamento, zona o referencias de entrega..." required>{{ old('address') }}</textarea>
                        </div>
                        <span id="address-error" class="text-xs text-red-400 hidden flex items-center gap-1 mt-1">
                            <i class="fa-solid fa-circle-info"></i> La dirección de entrega es obligatoria (máx. 500 caracteres)
                        </span>
                    </div>

                    <!-- Phone Input -->
                    <div class="space-y-2">
                        <label for="phone" class="text-xs font-semibold uppercase tracking-wider text-slate-300 block">Teléfono / Celular de Contacto</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                                placeholder="Ej. +591 76543210" required>
                        </div>
                        <span id="phone-error" class="text-xs text-red-400 hidden flex items-center gap-1 mt-1">
                            <i class="fa-solid fa-circle-info"></i> El teléfono es obligatorio (máx. 20 caracteres)
                        </span>
                    </div>

                    <!-- Checkout Warning / Info Box -->
                    <div class="p-4 rounded-xl bg-cyan-950/20 border border-cyan-900/20 text-xs text-cyan-300 flex items-start gap-3">
                        <i class="fa-solid fa-circle-info text-cyan-400 text-sm mt-0.5"></i>
                        <div>
                            <span class="font-bold block mb-0.5">Pago Contra Entrega</span>
                            Tu orden se registrará de forma segura. El pago se coordinará y realizará al recibir tus artículos deportivos en tu domicilio.
                        </div>
                    </div>

                    <!-- Submit Action Button -->
                    <div class="pt-6 border-t border-slate-900 flex justify-end">
                        <button type="submit" 
                            class="cursor-pointer w-full md:w-auto px-8 py-4 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 text-white font-bold text-sm tracking-wide shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                            <span>CONFIRMAR COMPRA</span>
                            <i class="fa-solid fa-circle-check"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Checkout Summary (Col Span 1) -->
        <div class="lg:col-span-1">
            <div class="glass-panel rounded-3xl p-6 shadow-xl border border-indigo-950/40 space-y-6">
                <h2 class="text-lg font-bold text-white border-b border-indigo-950/40 pb-3">Detalle de tu Compra</h2>
                
                <div class="divide-y divide-indigo-950/20 max-h-[300px] overflow-y-auto pr-1">
                    @foreach($cart as $id => $item)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-slate-900 border border-indigo-950/30 overflow-hidden flex items-center justify-center flex-shrink-0">
                                    @if($item['image_path'])
                                        <img src="{{ asset('storage/' . $item['image_path']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="text-indigo-400 text-xs">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-semibold text-white truncate max-w-[120px]">{{ $item['name'] }}</div>
                                    <span class="text-[10px] text-slate-400">{{ $item['quantity'] }} x ${{ number_format($item['price'], 2) }}</span>
                                </div>
                            </div>
                            <span class="font-bold text-white shrink-0">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-indigo-950/40 pt-4 space-y-3">
                    <div class="flex justify-between text-xs text-slate-400">
                        <span>Costo de artículos</span>
                        <span class="font-semibold text-slate-300">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-400">
                        <span>Envío regular</span>
                        <span class="font-bold text-emerald-400 uppercase tracking-wider text-[10px]">Gratis</span>
                    </div>
                    <div class="border-t border-indigo-950/40 pt-4 flex justify-between">
                        <span class="text-sm font-bold text-white">Total Final</span>
                        <span class="text-lg font-black text-cyan-400">${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // JS Frontend Form Validation
    const form = document.getElementById('checkout-form');
    const addressInput = document.getElementById('address');
    const phoneInput = document.getElementById('phone');

    const addressError = document.getElementById('address-error');
    const phoneError = document.getElementById('phone-error');

    form.addEventListener('submit', (e) => {
        let valid = true;

        // Address
        if (addressInput.value.trim().length === 0 || addressInput.value.trim().length > 500) {
            addressError.classList.remove('hidden');
            addressInput.classList.add('border-red-500');
            valid = false;
        } else {
            addressError.classList.add('hidden');
            addressInput.classList.remove('border-red-500');
        }

        // Phone
        if (phoneInput.value.trim().length === 0 || phoneInput.value.trim().length > 20) {
            phoneError.classList.remove('hidden');
            phoneInput.classList.add('border-red-500');
            valid = false;
        } else {
            phoneError.classList.add('hidden');
            phoneInput.classList.remove('border-red-500');
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    addressInput.addEventListener('input', () => {
        addressError.classList.add('hidden');
        addressInput.classList.remove('border-red-500');
    });

    phoneInput.addEventListener('input', () => {
        phoneError.classList.add('hidden');
        phoneInput.classList.remove('border-red-500');
    });
</script>
@endpush
