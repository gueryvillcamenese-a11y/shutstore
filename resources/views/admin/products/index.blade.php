@extends('layouts.app')

@section('title', 'Gestión de Productos')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-white flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-indigo-400"></i> GESTIÓN DE PRODUCTOS
            </h1>
            <p class="text-xs text-slate-400 mt-1">Administra el inventario de artículos deportivos de tu tienda</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.exports.products.csv') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-csv"></i> CSV
            </a>
            <a href="{{ route('admin.exports.products.xls') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-excel"></i> XLS
            </a>
            <a href="{{ route('admin.exports.products.pdf') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('admin.products.create') }}" 
                class="cursor-pointer inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-white font-bold text-sm px-5 py-3 rounded-xl shadow-lg hover:shadow-indigo-500/20 transform hover:-translate-y-0.5 transition-all">
                <i class="fa-solid fa-plus text-xs"></i> NUEVO ARTÍCULO
            </a>
        </div>
    </div>

    <!-- Products Table -->
    <div class="glass-panel rounded-3xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-indigo-950/40 bg-slate-900/40 text-slate-400 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">Artículo</th>
                        <th class="px-6 py-4">Código / Barcode</th>
                        <th class="px-6 py-4 text-right">Precio</th>
                        <th class="px-6 py-4 text-center">Stock</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-indigo-950/20 text-sm">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-900/40 transition-colors group">
                            <!-- Product Name & Thumbnail -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-slate-900 border border-indigo-950/40 overflow-hidden flex items-center justify-center flex-shrink-0 group-hover:border-indigo-500/30 transition-colors">
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="text-indigo-400 text-lg">
                                                <i class="fa-solid fa-image"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-white group-hover:text-cyan-400 transition-colors">{{ $product->name }}</div>
                                        <div class="text-xs text-slate-400 truncate max-w-xs md:max-w-md">{{ Str::limit($product->description, 60) }}</div>
                                    </div>
                                </div>
                            </td>
                            <!-- Barcode -->
                            <td class="px-6 py-4 font-mono text-xs text-slate-300">
                                {{ $product->barcode ?? 'N/A' }}
                            </td>
                            <!-- Price -->
                            <td class="px-6 py-4 text-right font-bold text-white">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <!-- Stock status -->
                            <td class="px-6 py-4 text-center">
                                @if($product->stock <= 0)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-500/10 text-red-400 border border-red-500/20">
                                        Sin Stock
                                    </span>
                                @elseif($product->stock <= 5)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        Bajo ({{ $product->stock }})
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        {{ $product->stock }} disp.
                                    </span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2.5">
                                    <!-- View Details -->
                                    <a href="{{ route('admin.products.show', $product) }}" 
                                       class="p-2 text-slate-400 hover:text-white bg-slate-900 border border-indigo-950/20 hover:border-indigo-500/30 rounded-xl transition-all"
                                       title="Ver detalles">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <!-- Edit -->
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="p-2 text-indigo-400 hover:text-white bg-slate-900 border border-indigo-950/20 hover:border-indigo-500/30 rounded-xl transition-all"
                                       title="Editar">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                    <!-- Delete -->
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="cursor-pointer p-2 text-red-400 hover:text-white hover:bg-red-500/80 bg-slate-900 border border-red-500/20 rounded-xl transition-all"
                                                title="Eliminar"
                                                onclick="return confirm('¿Estás seguro de que deseas eliminar este producto?')">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fa-solid fa-box-open text-3xl text-slate-600"></i>
                                    <span>No se encontraron artículos deportivos registrados.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Links -->
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-indigo-950/40 bg-slate-950/20">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
