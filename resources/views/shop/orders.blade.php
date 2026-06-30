@extends('layouts.app')

@section('title', 'Mis Pedidos')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10 max-w-5xl">
    
    <!-- Page Header -->
    <div class="mb-10">
        <h1 class="text-3xl font-black tracking-tight text-white flex items-center gap-2">
            <i class="fa-solid fa-box-open text-cyan-400"></i> MIS PEDIDOS
        </h1>
        <p class="text-xs text-slate-400 mt-1">Historial de compras y seguimiento del estado de entrega</p>
    </div>

    @forelse($orders as $order)
        <!-- Order Card -->
        <div class="glass-panel rounded-3xl p-6 md:p-8 mb-8 shadow-xl border border-indigo-950/30 relative overflow-hidden group print:bg-white print:text-black print:border-none print:shadow-none print:p-0 print:mb-0">
            
            <!-- Glow background overlay -->
            <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full bg-indigo-500/5 blur-2xl"></div>

            <!-- Card Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-indigo-950/20 pb-4 mb-6">
                <div class="space-y-1">
                    <div class="flex items-center gap-3">
                        <span class="text-lg font-black text-white">PEDIDO #{{ $order->id }}</span>
                        
                        <!-- Status Badge -->
                        @if($order->status === 'pending')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                <i class="fa-solid fa-spinner animate-spin text-[8px]"></i> Pendiente
                            </span>
                        @elseif($order->status === 'completed')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                <i class="fa-solid fa-circle-check text-[8px]"></i> Completado
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-500/10 text-red-400 border border-red-500/20">
                                <i class="fa-solid fa-circle-xmark text-[8px]"></i> Cancelado
                            </span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-400">
                        Realizado el: <span class="text-slate-300 font-medium">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <!-- Print Receipt Button -->
                    <button type="button" onclick="printReceipt({{ $order->id }})"
                        class="cursor-pointer inline-flex items-center gap-1.5 bg-slate-900 border border-indigo-950/20 hover:border-cyan-500/30 text-xs text-slate-300 hover:text-white px-3.5 py-2 rounded-xl transition-all">
                        <i class="fa-solid fa-print"></i> Imprimir Recibo
                    </button>

                    <!-- Cancel button -->
                    @if($order->status === 'pending')
                        <form action="{{ route('shop.orders.cancel', $order) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                class="cursor-pointer inline-flex items-center gap-1.5 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/20 px-3.5 py-2 rounded-xl text-xs font-bold transition-all shadow-sm"
                                onclick="return confirm('¿Estás seguro de que deseas cancelar este pedido? Se restablecerá el inventario.')">
                                <i class="fa-solid fa-xmark"></i> Cancelar Pedido
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Card Body: Grid of details and items -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Delivery Details -->
                <div class="md:col-span-1 space-y-4">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Detalles de Entrega</h3>
                    <div class="space-y-3.5 text-xs text-slate-300">
                        <div>
                            <span class="text-slate-500 block mb-0.5">Dirección de Envío</span>
                            <span class="font-medium leading-relaxed block">{{ $order->address }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block mb-0.5">Teléfono de Contacto</span>
                            <span class="font-medium leading-relaxed font-mono block">{{ $order->phone }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block mb-0.5">Método de Pago</span>
                            <span class="font-semibold text-cyan-400 flex items-center gap-1">
                                <i class="fa-solid fa-truck"></i> Pago Contra Entrega
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="md:col-span-2 space-y-4">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Artículos Comprados</h3>
                    <div class="rounded-2xl border border-indigo-950/20 overflow-hidden bg-slate-950/40">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-indigo-950/20 bg-slate-900/20 text-slate-400 font-bold uppercase">
                                    <th class="px-4 py-3">Artículo</th>
                                    <th class="px-4 py-3 text-center">Cant.</th>
                                    <th class="px-4 py-3 text-right">Precio Unitario</th>
                                    <th class="px-4 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-indigo-950/10 text-slate-300">
                                @foreach($order->products as $product)
                                    <tr class="hover:bg-slate-900/10 transition-colors">
                                        <td class="px-4 py-3 font-semibold text-white">
                                            {{ $product->name }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            {{ $product->pivot->quantity }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono">
                                            ${{ number_format($product->pivot->price, 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold text-white font-mono">
                                            ${{ number_format($product->pivot->price * $product->pivot->quantity, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                                <!-- Order Total Row -->
                                <tr class="border-t border-indigo-950/30 bg-slate-900/10 text-sm font-bold text-white">
                                    <td colspan="3" class="px-4 py-3.5 text-right uppercase tracking-wider text-xs">Total del Pedido:</td>
                                    <td class="px-4 py-3.5 text-right text-cyan-400 font-black font-mono">
                                        ${{ number_format($order->total, 2) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Invisible Print Layout Container -->
            <div id="print-area-{{ $order->id }}" class="hidden">
                <style>
                    @media print {
                        body {
                            background: white !important;
                            color: black !important;
                            font-family: Arial, sans-serif !important;
                        }
                        .print-receipt {
                            padding: 20px;
                            max-width: 600px;
                            margin: 0 auto;
                        }
                        .print-header {
                            text-align: center;
                            border-bottom: 2px solid #000;
                            padding-bottom: 10px;
                            margin-bottom: 20px;
                        }
                        .print-title {
                            font-size: 24px;
                            font-weight: bold;
                        }
                        .print-grid {
                            display: flex;
                            justify-content: space-between;
                            margin-bottom: 20px;
                            font-size: 14px;
                        }
                        .print-table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-bottom: 20px;
                            font-size: 14px;
                        }
                        .print-table th, .print-table td {
                            border: 1px solid #ddd;
                            padding: 8px;
                            text-align: left;
                        }
                        .print-table th {
                            background-color: #f2f2f2;
                        }
                        .print-total {
                            text-align: right;
                            font-size: 16px;
                            font-weight: bold;
                            margin-top: 10px;
                        }
                        .print-footer {
                            text-align: center;
                            margin-top: 40px;
                            font-size: 12px;
                            color: #666;
                        }
                    }
                </style>
                <div class="print-receipt text-black">
                    <div class="print-header">
                        <div class="print-title">SHUTSTORE</div>
                        <div>Comprobante de Orden de Compra</div>
                        <div>Pedido #{{ $order->id }}</div>
                    </div>
                    <div class="print-grid">
                        <div>
                            <strong>Cliente:</strong> {{ auth()->user()->name }}<br>
                            <strong>Email:</strong> {{ auth()->user()->email }}<br>
                            <strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y H:i') }}
                        </div>
                        <div style="text-align: right;">
                            <strong>Dirección:</strong> {{ $order->address }}<br>
                            <strong>Teléfono:</strong> {{ $order->phone }}<br>
                            <strong>Estado:</strong> {{ strtoupper($order->status) }}
                        </div>
                    </div>
                    <table class="print-table">
                        <thead>
                            <tr>
                                <th>Artículo Deportivo</th>
                                <th style="text-align: center;">Cant.</th>
                                <th style="text-align: right;">Precio</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->products as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td style="text-align: center;">{{ $product->pivot->quantity }}</td>
                                    <td style="text-align: right;">${{ number_format($product->pivot->price, 2) }}</td>
                                    <td style="text-align: right;">${{ number_format($product->pivot->price * $product->pivot->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="print-total">
                        Total General a Pagar: ${{ number_format($order->total, 2) }}
                    </div>
                    <div class="print-footer">
                        ¡Gracias por comprar en ShutStore!<br>
                        Materia: Diseño y Programación Web II - Examen Final CATEC
                    </div>
                </div>
            </div>

        </div>
    @empty
        <!-- Empty Orders State -->
        <div class="py-16 text-center text-slate-400 glass-panel rounded-3xl max-w-2xl mx-auto border border-indigo-950/20">
            <div class="flex flex-col items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-slate-900 flex items-center justify-center text-slate-600 text-2xl">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">No tienes pedidos registrados</h3>
                    <p class="text-xs text-slate-500 mt-1">Realiza tu primer pedido de artículos deportivos en nuestro catálogo.</p>
                </div>
                <a href="{{ route('shop.index') }}" 
                    class="mt-2 inline-flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-600 hover:to-cyan-600 text-white font-bold text-xs px-5 py-3 rounded-xl shadow-lg">
                    Comprar Artículos
                </a>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
    // Print Receipt logic (Outstanding UI element)
    function printReceipt(orderId) {
        const printContent = document.getElementById(`print-area-${orderId}`).innerHTML;
        const originalContent = document.body.innerHTML;
        
        // Temporarily swap body HTML, trigger print, and restore original content
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        
        // Reload to restore JS event listeners
        window.location.reload();
    }
</script>
@endpush
