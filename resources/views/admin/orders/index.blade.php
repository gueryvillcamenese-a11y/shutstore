@extends('layouts.app')

@section('title', 'Gestión de Pedidos')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-white flex items-center gap-2">
                <i class="fa-solid fa-receipt text-indigo-400"></i> GESTIÓN DE PEDIDOS
            </h1>
            <p class="text-xs text-slate-400 mt-1">Monitorea las órdenes de compra de tus clientes y actualiza sus estados</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.exports.orders.csv') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-csv"></i> CSV
            </a>
            <a href="{{ route('admin.exports.orders.xls') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-excel"></i> XLS
            </a>
            <a href="{{ route('admin.exports.orders.pdf') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-pdf"></i> PDF
            </a>
        </div>
    </div>

    <!-- Filters Panel -->
    <div class="glass-panel rounded-3xl p-5 mb-8 border border-indigo-950/40">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.orders.index') }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ !request('status') ? 'bg-indigo-600 text-white shadow-md' : 'bg-slate-900 text-slate-300 border border-slate-800 hover:text-white' }}">
                    Todos
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('status') === 'pending' ? 'bg-amber-500 text-slate-950 shadow-md' : 'bg-slate-900 text-slate-300 border border-slate-800 hover:text-white' }}">
                    Pendientes
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('status') === 'completed' ? 'bg-emerald-500 text-slate-950 shadow-md' : 'bg-slate-900 text-slate-300 border border-slate-800 hover:text-white' }}">
                    Completados
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('status') === 'cancelled' ? 'bg-red-500 text-white shadow-md' : 'bg-slate-900 text-slate-300 border border-slate-800 hover:text-white' }}">
                    Cancelados
                </a>
            </div>
            
            <div class="text-xs text-slate-400">
                Total en esta vista: <span class="font-bold text-white">{{ $orders->total() }} pedidos</span>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="glass-panel rounded-3xl overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-indigo-950/40 bg-slate-900/40 text-slate-400 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">Pedido #</th>
                        <th class="px-6 py-4">Cliente</th>
                        <th class="px-6 py-4">Artículos</th>
                        <th class="px-6 py-4">Envío / Teléfono</th>
                        <th class="px-6 py-4 text-right">Total Facturado</th>
                        <th class="px-6 py-4 text-center">Estado del Pedido</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-indigo-950/20 text-sm">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-900/40 transition-colors group">
                            
                            <!-- ID and Date -->
                            <td class="px-6 py-4">
                                <div class="font-bold text-white">#{{ $order->id }}</div>
                                <div class="text-[10px] text-slate-500 mt-0.5">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                            </td>

                            <!-- Client Info -->
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-200">{{ $order->user->name }}</div>
                                <div class="text-xs text-slate-400 font-mono mt-0.5">{{ $order->user->email }}</div>
                            </td>

                            <!-- Order Items summary -->
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    @foreach($order->products as $product)
                                        <div class="text-xs text-slate-300 flex items-center gap-1.5">
                                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                                            <span class="font-medium text-white">{{ $product->pivot->quantity }}x</span>
                                            <span class="truncate max-w-[120px]">{{ $product->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <!-- Shipping Details -->
                            <td class="px-6 py-4 text-xs">
                                <div class="text-slate-300 truncate max-w-[180px]" title="{{ $order->address }}">
                                    <i class="fa-solid fa-location-dot text-slate-500 mr-1"></i> {{ $order->address }}
                                </div>
                                <div class="text-slate-400 mt-1 font-mono">
                                    <i class="fa-solid fa-phone text-slate-500 mr-1"></i> {{ $order->phone }}
                                </div>
                            </td>

                            <!-- Total Price -->
                            <td class="px-6 py-4 text-right font-black text-white font-mono">
                                ${{ number_format($order->total, 2) }}
                            </td>

                            <!-- Status Dropdown Form (Interactive) -->
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="inline-block">
                                    @csrf
                                    <div class="relative inline-block">
                                        <select name="status" onchange="this.form.submit()"
                                            class="cursor-pointer text-xs font-bold rounded-xl py-2 pl-3 pr-8 appearance-none border transition-all focus:outline-none focus:ring-1
                                            @if($order->status === 'pending')
                                                bg-amber-500/10 text-amber-400 border-amber-500/30 focus:border-amber-400 focus:ring-amber-400
                                            @elseif($order->status === 'completed')
                                                bg-emerald-500/10 text-emerald-400 border-emerald-500/30 focus:border-emerald-400 focus:ring-emerald-400
                                            @else
                                                bg-red-500/10 text-red-400 border-red-500/30 focus:border-red-400 focus:ring-red-400
                                            @endif">
                                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pendiente</option>
                                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completado</option>
                                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                                        </select>
                                        <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs
                                            @if($order->status === 'pending') text-amber-400
                                            @elseif($order->status === 'completed') text-emerald-400
                                            @else text-red-400
                                            @endif">
                                            <i class="fa-solid fa-chevron-down text-[9px]"></i>
                                        </span>
                                    </div>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fa-solid fa-receipt text-3xl text-slate-600"></i>
                                    <span>No se encontraron pedidos con el filtro actual.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-indigo-950/40 bg-slate-950/20">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
