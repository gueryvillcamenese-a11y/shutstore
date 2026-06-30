@extends('layouts.app')

@section('title', 'Catálogo de Artículos')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
    
    <!-- Hero Header Section -->
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h1 class="text-4xl md:text-5xl font-black tracking-tight text-white mb-4">
            EQUIPAMIENTO <span class="bg-gradient-to-r from-indigo-400 via-purple-300 to-cyan-300 bg-clip-text text-transparent">ALTO RENDIMIENTO</span>
        </h1>
        <p class="text-xs md:text-sm text-slate-400">
            Descubre nuestra exclusiva colección de artículos deportivos profesionales para llevar tu rendimiento al siguiente nivel.
        </p>
    </div>

    <!-- Search and Filters Panel -->
    <div class="glass-panel rounded-3xl p-6 mb-10 shadow-xl border border-indigo-950/40">
        <form action="{{ route('shop.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-4">
            <!-- Search bar -->
            <div class="relative w-full md:flex-grow">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full bg-slate-900/60 border border-slate-800 rounded-xl py-3 pl-10 pr-4 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all"
                    placeholder="Buscar balones, zapatillas, raquetas, mochilas...">
            </div>

            <!-- In stock filter checkbox -->
            <div class="flex items-center space-x-3 w-full md:w-auto shrink-0 py-1.5 md:py-0 px-2 md:px-0">
                <input type="checkbox" name="in_stock" id="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}
                    class="h-4 w-4 rounded bg-slate-900 border-slate-800 text-indigo-500 focus:ring-indigo-500 focus:ring-offset-slate-900 focus:ring-offset-2">
                <label for="in_stock" class="text-xs text-slate-300 cursor-pointer select-none">Solo artículos disponibles</label>
            </div>

            <!-- Actions buttons -->
            <div class="flex items-center gap-2 w-full md:w-auto">
                <button type="submit" 
                    class="cursor-pointer w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-5 py-3 rounded-xl transition-all shadow-md">
                    Filtrar
                </button>
                @if(request()->anyFilled(['search', 'in_stock']))
                    <a href="{{ route('shop.index') }}" 
                        class="text-center w-full md:w-auto bg-slate-900 hover:bg-slate-900/80 text-slate-300 border border-slate-800 font-bold text-xs px-5 py-3 rounded-xl transition-all">
                        Limpiar
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($products as $product)
            <!-- Product Card -->
            <div class="glass-panel rounded-3xl overflow-hidden shadow-xl border border-indigo-950/30 glass-panel-hover flex flex-col justify-between h-full relative group">
                
                <!-- Stock status badge -->
                <div class="absolute top-4 right-4 z-10">
                    @if($product->stock <= 0)
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-red-950/80 text-red-300 border border-red-500/20 backdrop-blur-sm">
                            Agotado
                        </span>
                    @elseif($product->stock <= 5)
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-amber-950/80 text-amber-300 border border-amber-500/20 backdrop-blur-sm">
                            Últimas {{ $product->stock }} u.
                        </span>
                    @endif
                </div>

                <!-- Product Thumbnail Container -->
                <div class="w-full aspect-video md:aspect-[4/3] bg-slate-900/40 relative overflow-hidden flex items-center justify-center p-4 border-b border-indigo-950/10">
                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" 
                            class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="text-indigo-400 text-5xl py-10">
                            <i class="fa-solid fa-image"></i>
                        </div>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex justify-between items-start gap-2">
                            <h3 class="text-base font-bold text-white group-hover:text-cyan-400 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h3>
                            <span class="text-lg font-black text-white shrink-0">
                                ${{ number_format($product->price, 2) }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed h-8">
                            {{ $product->description }}
                        </p>
                    </div>

                    <!-- Add to Cart AJAX Action -->
                    <div class="pt-4 border-t border-indigo-950/20">
                        @if($product->stock > 0)
                            <button type="button" 
                                onclick="addToCart({{ $product->id }})"
                                class="cursor-pointer w-full py-3 px-4 rounded-xl bg-slate-900 border border-indigo-950/20 hover:border-cyan-500/30 text-white font-bold text-xs tracking-wider transition-all flex items-center justify-center gap-2 group-hover:bg-gradient-to-r group-hover:from-indigo-600 group-hover:to-cyan-600 group-hover:border-transparent group-hover:shadow-md">
                                <i class="fa-solid fa-cart-plus text-xs"></i>
                                <span>AÑADIR AL CARRITO</span>
                            </button>
                        @else
                            <button type="button" disabled
                                class="w-full py-3 px-4 rounded-xl bg-slate-900 border border-slate-950 text-slate-500 font-bold text-xs tracking-wider cursor-not-allowed flex items-center justify-center gap-2">
                                <i class="fa-solid fa-ban text-xs"></i>
                                <span>SIN EXISTENCIAS</span>
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full py-16 text-center text-slate-400 glass-panel rounded-3xl border border-indigo-950/20">
                <div class="flex flex-col items-center gap-4">
                    <i class="fa-solid fa-store-slash text-4xl text-slate-600"></i>
                    <div>
                        <div class="text-lg font-bold text-white">No hay artículos disponibles</div>
                        <div class="text-xs text-slate-500 mt-1">Prueba a buscar con otros filtros o términos.</div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    @if($products->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $products->links() }}
        </div>
    @endif
</div>

<!-- Floating Custom Toast (Aesthetic Feedbacks) -->
<div id="toast-notification" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none max-w-sm w-full">
    <div class="glass-panel p-4 rounded-2xl shadow-2xl border-l-4 border-cyan-400 text-white flex items-center gap-3.5">
        <div class="w-8 h-8 rounded-full bg-cyan-400/10 flex items-center justify-center text-cyan-400 shrink-0">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div class="flex-grow">
            <div class="text-xs font-bold text-white">Carrito de Compras</div>
            <div id="toast-message" class="text-[10px] text-slate-300 mt-0.5">Producto añadido.</div>
        </div>
        <button type="button" class="text-slate-400 hover:text-white" onclick="hideToast()">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX Add to Cart Logic
    function addToCart(productId) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch('/shop/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: 1
            })
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(({ status, body }) => {
            if (status === 200 && body.success) {
                // Update badge values in layout
                updateCartBadges(body.cart_count);
                showToast(body.message, 'success');
            } else {
                showToast(body.message || 'Error al agregar al carrito.', 'error');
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
            
            // Adjust border color based on status
            const container = toast.querySelector('div');
            if (type === 'success') {
                container.className = "glass-panel p-4 rounded-2xl shadow-2xl border-l-4 border-cyan-400 text-white flex items-center gap-3.5";
            } else {
                container.className = "glass-panel p-4 rounded-2xl shadow-2xl border-l-4 border-red-500 text-white flex items-center gap-3.5";
            }

            // Animate in
            toast.classList.remove('translate-y-20', 'opacity-0');
            
            // Auto hide after 4 seconds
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
