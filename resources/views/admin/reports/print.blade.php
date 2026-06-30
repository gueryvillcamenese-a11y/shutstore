<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Ejecutivo de Ventas - ShutStore</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            background-color: #fff;
            margin: 30px;
            font-size: 13px;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }
        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            font-size: 11px;
            color: #555;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .kpis-container {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 30px;
        }
        .kpi-card {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            background-color: #fcfcfc;
        }
        .kpi-title {
            font-size: 11px;
            text-transform: uppercase;
            color: #777;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .kpi-value {
            font-size: 22px;
            font-weight: bold;
            color: #111;
        }
        .section-title {
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-mono {
            font-family: Courier, monospace;
        }
        .bold {
            font-weight: bold;
        }
        .alert-row {
            background-color: #fff9db !important;
        }
        .alert-row-critical {
            background-color: #fff0f0 !important;
        }
        @media print {
            body {
                margin: 20px;
            }
            .no-print {
                display: none !important;
            }
        }
        .print-btn-bar {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .print-btn {
            background-color: #4f46e5;
            color: white;
            border: none;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
        }
        .print-btn:hover {
            background-color: #4338ca;
        }
    </style>
</head>
<body>

    <!-- Print Action Bar (Hidden on print) -->
    <div class="print-btn-bar no-print">
        <span style="font-size: 12px; color: #475569;">
            <strong>Vista de Impresión:</strong> Presiona el botón para imprimir o guardar como PDF en tu navegador.
        </span>
        <div>
            <button onclick="window.close()" style="background-color: transparent; border: 1px solid #cbd5e1; color: #475569; padding: 8px 16px; font-size: 12px; font-weight: bold; border-radius: 6px; cursor: pointer; margin-right: 8px;">
                Cerrar
            </button>
            <button onclick="window.print()" class="print-btn">
                Imprimir / Guardar PDF
            </button>
        </div>
    </div>

    <!-- Document Header -->
    <div class="header">
        <h1>SHUTSTORE</h1>
        <p>Reporte Ejecutivo de Rendimiento del Negocio</p>
    </div>

    <!-- Meta Info -->
    <div class="meta-info">
        <div>
            <strong>Materia:</strong> Diseño y Programación Web II (Examen Final)<br>
            <strong>Carrera:</strong> Sistemas Informáticos - CATEC
        </div>
        <div style="text-align: right;">
            <strong>Fecha de Generación:</strong> {{ $metrics['generatedAt'] }}<br>
            <strong>Base de Datos:</strong> SQLite (Local)
        </div>
    </div>

    <!-- KPIs Container -->
    <div class="kpis-container">
        <div class="kpi-card">
            <div class="kpi-title">Ventas Totales</div>
            <div class="kpi-value">${{ number_format($metrics['totalSales'], 2) }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-title">Pedidos Concretados</div>
            <div class="kpi-value">{{ $metrics['ordersCount'] }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-title">Ticket Promedio</div>
            <div class="kpi-value">${{ number_format($metrics['averageTicket'], 2) }}</div>
        </div>
    </div>

    <!-- Sales Trend Table -->
    <div class="section-title">Historial de Ventas (Últimos 7 Días)</div>
    <table>
        <thead>
            <tr>
                <th>Fecha / Día</th>
                <th class="text-right">Monto Facturado ($)</th>
                <th>Estado de Ventas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($metrics['chartData'] as $item)
                <tr>
                    <td class="bold">{{ $item['label'] }}</td>
                    <td class="text-right font-mono">${{ number_format($item['amount'], 2) }}</td>
                    <td>
                        @if($item['amount'] > 0)
                            Ventas Registradas
                        @else
                            Sin Movimiento Comercial
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Top Selling Products -->
    <div class="section-title">Artículos Deportivos Más Vendidos</div>
    <table>
        <thead>
            <tr>
                <th>Código de Barras</th>
                <th>Artículo Deportivo</th>
                <th class="text-center">Cant. Vendida</th>
                <th class="text-right">Precio Unitario</th>
                <th class="text-right">Total Recaudado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($metrics['topProducts'] as $product)
                <tr>
                    <td class="font-mono text-center">{{ $product->barcode ?? 'N/A' }}</td>
                    <td class="bold">{{ $product->name }}</td>
                    <td class="text-center">{{ $product->total_qty_sold }} unidades</td>
                    <td class="text-right font-mono">${{ number_format($product->price, 2) }}</td>
                    <td class="text-right font-mono bold">${{ number_format($product->total_revenue_generated, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No se registran ventas acumuladas en el sistema.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Inventory Stock Warnings -->
    <div class="section-title">Alertas de Stock de Inventario</div>
    <table>
        <thead>
            <tr>
                <th>Código de Barras</th>
                <th>Artículo Deportivo</th>
                <th class="text-right">Precio</th>
                <th class="text-center">Stock Actual</th>
                <th>Estado Crítico</th>
            </tr>
        </thead>
        <tbody>
            @forelse($metrics['lowStockProducts'] as $product)
                <tr class="{{ $product->stock === 0 ? 'alert-row-critical' : 'alert-row' }}">
                    <td class="font-mono text-center">{{ $product->barcode ?? 'N/A' }}</td>
                    <td class="bold">{{ $product->name }}</td>
                    <td class="text-right font-mono">${{ number_format($product->price, 2) }}</td>
                    <td class="text-center bold">{{ $product->stock }} u.</td>
                    <td class="bold" style="color: {{ $product->stock === 0 ? '#cc0000' : '#b28900' }};">
                        {{ $product->stock === 0 ? 'Agotado (Requiere Reposición)' : 'Stock Mínimo' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: green; font-weight: bold;">
                        No existen alertas de inventario. Todos los artículos deportivos cuentan con stock suficiente.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Auto print triggers on load -->
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            // Auto open print window after a tiny delay
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
