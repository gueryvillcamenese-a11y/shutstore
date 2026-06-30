<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte General - ShutStore</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #333; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; font-size: 11px; margin-bottom: 20px; }
        .kpis { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .kpi-card { border: 1px solid #ddd; padding: 10px; text-align: center; width: 30%; }
        .kpi-card .value { font-size: 18px; font-weight: bold; color: #4f46e5; }
        .kpi-card .label { font-size: 10px; color: #666; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #4f46e5; color: white; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9fafb; }
        h2 { color: #4f46e5; font-size: 14px; margin: 15px 0 8px; }
        .footer { text-align: center; color: #999; font-size: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Reporte General - ShutStore</h1>
    <div class="subtitle">Generado el {{ now()->format('d/m/Y H:i') }}</div>

    <div class="kpis">
        <div class="kpi-card">
            <div class="value">${{ number_format($metrics['totalSales'], 2) }}</div>
            <div class="label">Ventas Totales</div>
        </div>
        <div class="kpi-card">
            <div class="value">{{ $metrics['ordersCount'] }}</div>
            <div class="label">Pedidos</div>
        </div>
        <div class="kpi-card">
            <div class="value">${{ number_format($metrics['averageTicket'], 2) }}</div>
            <div class="label">Ticket Promedio</div>
        </div>
    </div>

    <h2>Productos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Código</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>${{ number_format($p->price, 2) }}</td>
                    <td>{{ $p->stock }}</td>
                    <td>{{ $p->barcode }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">ShutStore - Todos los derechos reservados</div>
</body>
</html>
