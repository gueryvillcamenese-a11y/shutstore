@extends('layouts.app')

@section('title', 'Carrito de Compras')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
    
    <!-- Page Header -->
    <div class="mb-10">
        <h1 class="text-3xl font-black tracking-tight text-white flex items-center gap-2">
            <i class="fa-solid fa-cart-shopping text-cyan-400"></i> CARRITO DE COMPRAS
        </h1>
        <p class="text-xs text-slate-400 mt-1">Revisa y ajusta los artículos deportivos antes de proceder a la compra</p>
    </div>

    @if(empty($cart))
        <!-- Empty Cart Fallback -->
        <div id="empty-cart-container" class="py-16 text-center text-slate-400 glass-panel rounded-3xl max-w-2xl mx-auto border border-indigo-950/20">
            <div class="flex flex-col items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-slate-900 flex items-center justify-center text-slate-600 text-2xl">
                    <i class="fa-solid fa-cart-arrow-down"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Tu carrito está vacío</h3>
                    <p class="text-xs text-slate-500 mt-1">¿Aún no has decidido qué comprar? Visita nuestro catálogo.</p>
                </div>
                <a href="{{ route('shop.index') }}" 
                    class="mt-2 inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-white font-bold text-xs px-5 py-3 rounded-xl shadow-lg">
                    Ir al Catálogo de Deportes
                </a>
            </div>
        </div>
        
        <!-- Cart Table and Summary (Hidden initially when empty, otherwise visible) -->
        <div id="cart-workspace" class="hidden grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Workspace skeleton for template consistency -->
        </div>
    @else
        <!-- Cart Table and Summary -->
        <div id="cart-workspace" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Cart Items List (Col Span 2) -->
            <div class="lg:col-span-2 space-y-4">
                <div class="glass-panel rounded-3xl overflow-hidden shadow-xl border border-indigo-950/30">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-indigo-950/40 bg-slate-900/40 text-slate-400 text-xs font-bold uppercase tracking-wider">
                                    <th class="px-6 py-4">Artículo</th>
                                    <th class="px-6 py-4 text-center">Cantidad</th>
                                    <th class="px-6 py-4 text-right">Precio Unitario</th>
                                    <th class="px-6 py-4 text-right">Subtotal</th>
                                    <th class="px-6 py-4 text-center">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-indigo-950/20 text-sm">
                                @foreach($cart as $id => $item)
                                    <tr id="cart-row-{{ $id }}" class="hover:bg-slate-900/40 transition-colors group">
                                        <!-- Product info -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-xl bg-slate-900 border border-indigo-950/40 overflow-hidden flex items-center justify-center flex-shrink-0">
                                                    @if($item['image_path'])
                                                        <img src="{{ asset('storage/' . $item['image_path']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="text-indigo-400 text-lg">
                                                            <i class="fa-solid fa-image"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="font-bold text-white group-hover:text-cyan-400 transition-colors">{{ $item['name'] }}</div>
                                                    <span class="text-[10px] text-slate-500 font-mono">ID: {{ $item['id'] }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Quantity Controls (AJAX) -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-center">
                                                <div class="flex items-center bg-slate-900 border border-indigo-950/30 rounded-xl p-1 max-w-[120px]">
                                                    <button type="button" 
                                                        onclick="updateQuantity({{ $id }}, -1)"
                                                        class="cursor-pointer w-7 h-7 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center transition-colors">
                                                        <i class="fa-solid fa-minus text-[10px]"></i>
                                                    </button>
                                                    <input type="text" id="qty-input-{{ $id }}" value="{{ $item['quantity'] }}" readonly
                                                        class="w-8 text-center text-xs font-bold text-white bg-transparent focus:outline-none select-none">
                                                    <button type="button" 
                                                        onclick="updateQuantity({{ $id }}, 1)"
                                                        class="cursor-pointer w-7 h-7 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white flex items-center justify-center transition-colors">
                                                        <i class="fa-solid fa-plus text-[10px]"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Price -->
                                        <td class="px-6 py-4 text-right text-slate-300 font-medium">
                                            ${{ number_format($item['price'], 2) }}
                                        </td>
                                        
                                        <!-- Subtotal -->
                                        <td id="subtotal-{{ $id }}" class="px-6 py-4 text-right font-bold text-white">
                                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </td>
                                        
                                        <!-- Remove Action (AJAX) -->
                                        <td class="px-6 py-4 text-center">
                                            <button type="button" 
                                                onclick="removeCartItem({{ $id }})"
                                                class="cursor-pointer p-2 text-slate-500 hover:text-red-400 bg-slate-950 rounded-xl border border-indigo-950/20 hover:border-red-500/20 transition-all">
                                                <i class="fa-solid fa-trash-can text-xs"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Cart Summary Sidebar (Col Span 1) -->
            <div class="lg:col-span-1">
                <div class="glass-panel rounded-3xl p-6 shadow-xl border border-indigo-950/40 space-y-6">
                    <h2 class="text-lg font-bold text-white border-b border-indigo-950/40 pb-3">Resumen del Pedido</h2>
                    
                    <div class="space-y-3.5">
                        <div class="flex justify-between text-xs text-slate-400">
                            <span>Subtotal del carrito</span>
                            <span id="summary-subtotal" class="font-semibold text-slate-300">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-xs text-slate-400">
                            <span>Impuestos / IVA (Incluido)</span>
                            <span class="font-semibold text-slate-300">$0.00</span>
                        </div>
                        <div class="flex justify-between text-xs text-slate-400">
                            <span>Envío</span>
                            <span class="font-semibold text-emerald-400 font-bold uppercase tracking-wider text-[10px]">Gratuito</span>
                        </div>
                        <div class="border-t border-indigo-950/40 pt-4 flex justify-between">
                            <span class="text-sm font-bold text-white">Total a pagar</span>
                            <span id="summary-total" class="text-xl font-black text-cyan-400">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <!-- Checkout Redirect -->
                    <a href="{{ route('shop.checkout') }}" 
                        class="text-center cursor-pointer w-full py-4 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 text-white font-bold text-sm tracking-wide shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                        <span>PROCEDER AL PAGO</span>
                        <i class="fa-solid fa-circle-chevron-right text-xs"></i>
                    </a>

                    <a href="{{ route('shop.index') }}" 
                        class="text-center block text-xs text-slate-400 hover:text-white transition-colors py-1">
                        <i class="fa-solid fa-chevron-left text-[9px] mr-1"></i> Seguir comprando artículos
                    </a>
                </div>
            </div>

        </div>

        <!-- Dynamic Empty Cart Container (Hidden initially if there are items, otherwise visible) -->
        <div id="empty-cart-container" class="hidden py-16 text-center text-slate-400 glass-panel rounded-3xl max-w-2xl mx-auto border border-indigo-950/20">
            <div class="flex flex-col items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-slate-900 flex items-center justify-center text-slate-600 text-2xl">
                    <i class="fa-solid fa-cart-arrow-down"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Tu carrito está vacío</h3>
                    <p class="text-xs text-slate-500 mt-1">¿Aún no has decidido qué comprar? Visita nuestro catálogo.</p>
                </div>
                <a href="{{ route('shop.index') }}" 
                    class="mt-2 inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-white font-bold text-xs px-5 py-3 rounded-xl shadow-lg">
                    Ir al Catálogo de Deportes
                </a>
            </div>
        </div>
    @endif
</div>

<!-- Floating Toast Container -->
<div id="toast-notification" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none max-w-sm w-full">
    <div class="glass-panel p-4 rounded-2xl shadow-2xl border-l-4 border-cyan-400 text-white flex items-center gap-3.5">
        <div class="w-8 h-8 rounded-full bg-cyan-400/10 flex items-center justify-center text-cyan-400 shrink-0">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div class="flex-grow">
            <div class="text-xs font-bold text-white">Carrito de Compras</div>
            <div id="toast-message" class="text-[10px] text-slate-300 mt-0.5">Cantidad actualizada.</div>
        </div>
        <button type="button" class="text-slate-400 hover:text-white" onclick="hideToast()">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX Quantity Updates
    function updateQuantity(productId, delta) {
        const input = document.getElementById(`qty-input-${productId}`);
        if (!input) return;

        let currentQty = parseInt(input.value);
        let newQty = currentQty + delta;

        if (newQty <= 0) return; // Cart item deletion must use the trash can icon

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/shop/cart/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: newQty
            })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                // Update UI values
                input.value = newQty;
                document.getElementById(`subtotal-${productId}`).textContent = `$${body.subtotal}`;
                document.getElementById('summary-subtotal').textContent = `$${body.total}`;
                document.getElementById('summary-total').textContent = `$${body.total}`;
                
                // Update badges
                updateCartBadges(body.cart_count);
                showToast(body.message, 'success');
            } else {
                showToast(body.message || 'Error al actualizar la cantidad.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Ocurrió un error de red al procesar tu solicitud.', 'error');
        });
    }

    // AJAX Item Removal
    function removeCartItem(productId) {
        if (!confirm('¿Estás seguro de que deseas eliminar este artículo de tu carrito?')) return;

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/shop/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                // Remove row from table
                const row = document.getElementById(`cart-row-${productId}`);
                if (row) row.remove();

                // Update total
                document.getElementById('summary-subtotal').textContent = `$${body.total}`;
                document.getElementById('summary-total').textContent = `$${body.total}`;
                
                // Update badges
                updateCartBadges(body.cart_count);
                showToast(body.message, 'success');

                // If cart is completely empty, reload page to trigger empty state view
                if (body.cart_count === 0) {
                    // Hide cart workspace and show empty view
                    document.getElementById('cart-workspace').remove();
                    
                    const emptyContainers = document.querySelectorAll('#empty-cart-container');
                    emptyContainers.forEach(container => {
                        container.classList.remove('hidden');
                    });
                }
            } else {
                showToast(body.message || 'Error al eliminar el artículo.', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Ocurrió un error de red al procesar tu solicitud.', 'error');
        });
    }

    function updateCartBadges(count) {
        const badge = document.getElementById('cart-count-badge');
        const badgeMobile = document.getElementById('cart-count-badge-mobile');
        
        if (badge) badge.textContent = count;
        if (badgeMobile) badgeMobile.textContent = count;
    }

    function showToast(message, type) {
        const toast = document.getElementById('toast-notification');
        const toastMsg = document.getElementById('toast-message');
        
        if (toast && toastMsg) {
            toastMsg.textContent = message;
            
            const container = toast.querySelector('div');
            if (type === 'success') {
                container.className = "glass-panel p-4 rounded-2xl shadow-2xl border-l-4 border-cyan-400 text-white flex items-center gap-3.5";
            } else {
                container.className = "glass-panel p-4 rounded-2xl shadow-2xl border-l-4 border-red-500 text-white flex items-center gap-3.5";
            }

            toast.classList.remove('translate-y-20', 'opacity-0');
            
            clearTimeout(window.toastTimeout);
            window.toastTimeout = setTimeout(hideToast, 4000);
        }
    }

    function hideToast() {
        const toast = document.getElementById('toast-notification');
        if (toast) {
            toast.classList.add('translate-y-20', 'opacity-0');
        }
    }
</script>
@endpush
