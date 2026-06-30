@extends('layouts.app')

@section('title', 'Panel de Control - Dashboard')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
    
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-white flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-indigo-400"></i> PANEL DE CONTROL
            </h1>
            <p class="text-xs text-slate-400 mt-1">Monitorea y analiza las métricas clave de rendimiento en tiempo real</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.exports.report.csv') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-csv"></i> CSV
            </a>
            <a href="{{ route('admin.exports.report.xls') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-excel"></i> XLS
            </a>
            <a href="{{ route('admin.exports.report.pdf') }}"
                class="cursor-pointer inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-900/80 text-slate-300 hover:text-white border border-indigo-950/20 hover:border-cyan-500/20 px-4 py-3 rounded-xl text-xs font-bold transition-all shadow-sm">
                <i class="fa-solid fa-file-pdf"></i> PDF
            </a>
        </div>
    </div>

    <!-- KPIs Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        <!-- Revenue Card -->
        <div class="glass-panel rounded-3xl p-6 shadow-lg relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full bg-emerald-500/5 blur-2xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Ventas del Mes</span>
                    <span class="text-3xl font-black text-white mt-1.5 block">
                        ${{ number_format($metrics['totalSales'], 2) }}
                    </span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 text-lg group-hover:scale-105 transition-transform duration-300">
                    <i class="fa-solid fa-money-bill-trend-up"></i>
                </div>
            </div>
            <div class="text-[10px] text-slate-500 mt-4">Calculado sobre pedidos no cancelados</div>
        </div>

        <!-- Orders Count Card -->
        <div class="glass-panel rounded-3xl p-6 shadow-lg relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full bg-cyan-500/5 blur-2xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Pedidos Concretados</span>
                    <span class="text-3xl font-black text-white mt-1.5 block">
                        {{ $metrics['ordersCount'] }}
                    </span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400 text-lg group-hover:scale-105 transition-transform duration-300">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="text-[10px] text-slate-500 mt-4">Excluye pedidos anulados o devueltos</div>
        </div>

        <!-- Ticket Medio Card -->
        <div class="glass-panel rounded-3xl p-6 shadow-lg relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full bg-indigo-500/5 blur-2xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Ticket Medio</span>
                    <span class="text-3xl font-black text-white mt-1.5 block">
                        ${{ number_format($metrics['averageTicket'], 2) }}
                    </span>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 text-lg group-hover:scale-105 transition-transform duration-300">
                    <i class="fa-solid fa-calculator"></i>
                </div>
            </div>
            <div class="text-[10px] text-slate-500 mt-4">Monto promedio facturado por pedido</div>
        </div>
    </div>

    <!-- Main Grid: Chart & Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
        
        <!-- Interactive SVG Chart Card (Col Span 2) -->
        <div class="lg:col-span-2 glass-panel rounded-3xl p-6 md:p-8 shadow-xl relative overflow-hidden flex flex-col justify-between">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-lg font-bold text-white">Métricas de Ventas Recientes</h2>
                    <p class="text-[10px] text-slate-400 mt-0.5">Historial de volumen facturado en los últimos 7 días</p>
                </div>
                <span class="text-[10px] font-bold text-indigo-400 bg-indigo-500/10 border border-indigo-500/20 rounded-lg px-2.5 py-1 uppercase tracking-wider">
                    Última Semana
                </span>
            </div>

            <!-- Dynamic SVG Bar Chart -->
            <div class="relative w-full h-[220px] mt-4 flex items-end">
                <!-- Chart grid lines -->
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                    <div class="w-full border-t border-indigo-950/20 text-[9px] text-slate-600 pt-1 flex justify-between">
                        <span>${{ number_format($metrics['maxSales'], 2) }}</span>
                    </div>
                    <div class="w-full border-t border-indigo-950/20 text-[9px] text-slate-600 pt-1 flex justify-between">
                        <span>${{ number_format($metrics['maxSales'] / 2, 2) }}</span>
                    </div>
                    <div class="w-full border-t border-indigo-950/20 text-[9px] text-slate-600 pt-1">
                        <span>$0.00</span>
                    </div>
                </div>

                <!-- Bars container -->
                <div class="relative z-10 w-full h-[180px] flex items-end justify-around px-8">
                    @foreach($metrics['chartData'] as $item)
                        @php
                            // Calculate percentage height
                            $heightPercent = $metrics['maxSales'] > 0 ? ($item['amount'] / $metrics['maxSales']) * 100 : 0;
                            // Safe minimum height for display if amount > 0
                            $heightPercent = ($item['amount'] > 0 && $heightPercent < 5) ? 5 : $heightPercent;
                        @endphp
                        <div class="flex flex-col items-center group w-1/12">
                            <!-- Tooltip -->
                            <div class="absolute bottom-[200px] bg-slate-900 border border-indigo-500/30 text-white text-[9px] font-mono font-bold rounded-lg px-2 py-1 shadow-md opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none tracking-wide z-20">
                                ${{ number_format($item['amount'], 2) }}
                            </div>
                            <!-- Bar fill -->
                            <div style="height: {{ $heightPercent }}%;" 
                                class="w-full bg-gradient-to-t from-indigo-600 to-cyan-400 group-hover:from-indigo-500 group-hover:to-cyan-300 rounded-t-lg transition-all duration-500 shadow-md">
                            </div>
                            <!-- Label -->
                            <span class="text-[9px] text-slate-400 font-semibold mt-2 truncate w-full text-center">
                                {{ $item['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Inventory Alerts Box (Col Span 1) -->
        <div class="lg:col-span-1 glass-panel rounded-3xl p-6 shadow-xl flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-white mb-1 flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-amber-400"></i> Alertas de Inventario
                </h2>
                <p class="text-[10px] text-slate-400 mb-4 border-b border-indigo-950/40 pb-3">Artículos deportivos con menos de 5 unidades</p>
                
                <div class="space-y-3 max-h-[220px] overflow-y-auto pr-1">
                    @forelse($metrics['lowStockProducts'] as $product)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-900/60 border border-indigo-950/10">
                            <div>
                                <div class="text-xs font-bold text-white truncate max-w-[140px]">{{ $product->name }}</div>
                                <div class="text-[10px] text-slate-400 font-mono mt-0.5">SKU: {{ $product->barcode ?? 'N/A' }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold shrink-0
                                @if($product->stock === 0) bg-red-500/10 text-red-400 border border-red-500/20
                                @else bg-amber-500/10 text-amber-400 border border-amber-500/20
                                @endif">
                                {{ $product->stock }} u.
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-10 text-slate-500 text-xs">
                            <i class="fa-solid fa-circle-check text-emerald-400 text-lg mb-2 block"></i>
                            El stock se encuentra saludable
                        </div>
                    @endforelse
                </div>
            </div>
            
            <a href="{{ route('admin.products.index') }}" 
                class="cursor-pointer text-center block w-full py-3.5 mt-4 rounded-xl bg-slate-900 border border-indigo-950/20 hover:border-cyan-500/20 text-xs text-white font-bold transition-all shadow-sm">
                Gestionar Catálogo Completo
            </a>
        </div>

    </div>

    <!-- Top Products Grid Table -->
    <div class="glass-panel rounded-3xl p-6 md:p-8 shadow-xl border border-indigo-950/30">
        <h2 class="text-lg font-bold text-white mb-1">Artículos Deportivos Más Vendidos</h2>
        <p class="text-[10px] text-slate-400 mb-6 border-b border-indigo-950/40 pb-3">Los productos más demandados por el volumen de venta acumulado</p>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-indigo-950/40 bg-slate-900/40 text-slate-400 font-bold uppercase">
                        <th class="px-4 py-3">Producto</th>
                        <th class="px-4 py-3 text-center">Unidades Vendidas</th>
                        <th class="px-4 py-3 text-right">Precio Unitario</th>
                        <th class="px-4 py-3 text-right">Recaudación Estimada</th>
                        <th class="px-4 py-3 text-center">Stock Actual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-indigo-950/10 text-slate-300">
                    @forelse($metrics['topProducts'] as $product)
                        <tr class="hover:bg-slate-900/10 transition-colors">
                            <td class="px-4 py-3 font-semibold text-white">
                                {{ $product->name }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-cyan-400">
                                {{ $product->total_qty_sold }} unidades
                            </td>
                            <td class="px-4 py-3 text-right font-mono">
                                ${{ number_format($product->price, 2) }}
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-white font-mono">
                                ${{ number_format($product->total_revenue_generated, 2) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($product->stock <= 5)
                                    <span class="text-amber-400 font-bold">{{ $product->stock }} (Bajo)</span>
                                @else
                                    <span class="text-slate-400">{{ $product->stock }} disp.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                No se registran ventas para listar productos más vendidos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
