@extends('layouts.app')

@section('title', 'Detalle de Artículo')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10 max-w-4xl">
    
    <!-- Page Header -->
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-slate-400 hover:text-white transition-colors flex items-center gap-1.5 mb-3">
            <i class="fa-solid fa-arrow-left"></i> VOLVER A LA LISTA
        </a>
        <h1 class="text-3xl font-black tracking-tight text-white uppercase">
            {{ $product->name }}
        </h1>
        <p class="text-xs text-slate-400 mt-1">Ficha técnica detallada del artículo deportivo</p>
    </div>

    <!-- Product Details Card -->
    <div class="glass-panel rounded-3xl p-8 shadow-2xl relative overflow-hidden neon-border-glow">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Product Image -->
            <div class="md:col-span-1 flex flex-col items-center">
                <div class="w-full aspect-square rounded-2xl bg-slate-900 border border-indigo-950/40 overflow-hidden flex items-center justify-center p-2">
                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain rounded-xl">
                    @else
                        <div class="text-indigo-400 text-6xl py-12">
                            <i class="fa-solid fa-image"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Specs -->
            <div class="md:col-span-2 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Barcode Badge -->
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-slate-900 border border-indigo-950/40 text-slate-300 font-mono">
                            <i class="fa-solid fa-barcode text-cyan-400"></i> {{ $product->barcode ?? 'SIN CÓDIGO' }}
                        </span>

                        <!-- Stock status -->
                        @if($product->stock <= 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-red-500/10 text-red-400 border border-red-500/20">
                                <i class="fa-solid fa-circle-exclamation"></i> Sin Existencias
                            </span>
                        @elseif($product->stock <= 5)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                <i class="fa-solid fa-triangle-exclamation"></i> Stock Crítico ({{ $product->stock }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                <i class="fa-solid fa-circle-check"></i> Stock Disponible ({{ $product->stock }} u.)
                            </span>
                        @endif
                    </div>

                    <!-- Price block -->
                    <div class="p-5 rounded-2xl bg-indigo-950/20 border border-indigo-950/30">
                        <div class="text-xs text-slate-400 uppercase tracking-wider font-bold">Precio de venta</div>
                        <div class="text-4xl font-black text-white mt-1">
                            ${{ number_format($product->price, 2) }}
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-1">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Descripción</h3>
                        <p class="text-sm text-slate-200 leading-relaxed font-sans">
                            {{ $product->description }}
                        </p>
                    </div>
                </div>

                <!-- Action controls -->
                <div class="pt-6 border-t border-slate-900 flex flex-wrap items-center justify-between gap-4">
                    <span class="text-xs text-slate-500">Registrado el: {{ $product->created_at->format('d/m/Y H:i') }}</span>
                    
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.products.edit', $product) }}" 
                            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-md transition-all">
                            <i class="fa-solid fa-pen text-[10px]"></i> EDITAR DATOS
                        </a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="cursor-pointer inline-flex items-center gap-2 bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500 hover:text-white font-bold text-xs px-4 py-2.5 rounded-xl transition-all"
                                onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')">
                                <i class="fa-solid fa-trash-can text-[10px]"></i> ELIMINAR
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
