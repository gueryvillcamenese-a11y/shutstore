@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<!-- Hero Section -->
<div class="relative py-20 lg:py-32 flex items-center justify-center overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-8 max-w-4xl">
        <!-- Logo Icon badge -->
        <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-cyan-400 text-xs font-black uppercase tracking-wider animate-pulse">
            <i class="fa-solid fa-fire-flame-curved text-sm"></i> Colección de Alto Rendimiento 2026
        </div>
        
        <h1 class="text-5xl md:text-7xl font-black tracking-tight text-white leading-tight">
            POTENCIA TU JUEGO CON <br>
            <span class="bg-gradient-to-r from-indigo-400 via-purple-300 to-cyan-300 bg-clip-text text-transparent text-glow">SHUTSTORE</span>
        </h1>
        
        <p class="text-sm md:text-base text-slate-400 max-w-2xl mx-auto leading-relaxed">
            La tienda deportiva definitiva para atletas comprometidos. Encuentra calzado, indumentaria oficial y accesorios deportivos de la más alta calidad y tecnología.
        </p>

        <!-- CTAs -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
            <a href="{{ route('shop.index') }}" 
                class="cursor-pointer w-full sm:w-auto px-8 py-4 rounded-xl bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-white font-bold text-sm tracking-wide shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                <span>EXPLORAR CATÁLOGO</span>
                <i class="fa-solid fa-circle-chevron-right text-xs"></i>
            </a>
            @guest
                <a href="{{ route('login') }}" 
                    class="cursor-pointer w-full sm:w-auto px-8 py-4 rounded-xl bg-slate-900 border border-indigo-950/40 hover:border-cyan-500/30 text-white font-semibold text-sm transition-all flex items-center justify-center gap-2">
                    <span>INICIAR SESIÓN</span>
                    <i class="fa-solid fa-right-to-bracket text-xs"></i>
                </a>
            @endguest
        </div>
    </div>
</div>

<!-- Features Spotlights Grid -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10 border-t border-indigo-950/20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="glass-panel rounded-3xl p-6 shadow-md relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-20 h-20 rounded-full bg-indigo-500/5 blur-xl"></div>
            <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 text-base mb-4 group-hover:scale-105 transition-transform duration-300">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <h3 class="text-sm font-bold text-white mb-2 uppercase tracking-wide">Entrega Express</h3>
            <p class="text-xs text-slate-400 leading-relaxed">
                Despachamos tus pedidos de manera ágil con nuestra modalidad de Pago Contra Entrega. Rápido y seguro en la puerta de tu hogar.
            </p>
        </div>

        <!-- Feature 2 -->
        <div class="glass-panel rounded-3xl p-6 shadow-md relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-20 h-20 rounded-full bg-cyan-500/5 blur-xl"></div>
            <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400 text-base mb-4 group-hover:scale-105 transition-transform duration-300">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h3 class="text-sm font-bold text-white mb-2 uppercase tracking-wide">Garantía Premium</h3>
            <p class="text-xs text-slate-400 leading-relaxed">
                Todos nuestros artículos deportivos cuentan con garantía oficial de marca y certificación de autenticidad de materiales de alto rendimiento.
            </p>
        </div>

        <!-- Feature 3 -->
        <div class="glass-panel rounded-3xl p-6 shadow-md relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-20 h-20 rounded-full bg-purple-500/5 blur-xl"></div>
            <div class="w-10 h-10 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400 text-base mb-4 group-hover:scale-105 transition-transform duration-300">
                <i class="fa-solid fa-rotate-left"></i>
            </div>
            <h3 class="text-sm font-bold text-white mb-2 uppercase tracking-wide">Cambios Flexibles</h3>
            <p class="text-xs text-slate-400 leading-relaxed">
                ¿No te quedó el calzado o la indumentaria? Tienes hasta 7 días hábiles para solicitar un cambio de talla sin costo de recargo.
            </p>
        </div>
    </div>
</div>
@endsection
