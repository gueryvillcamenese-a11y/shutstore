<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pedidos - ShutStore</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4f46e5; color: white; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9fafb; }
        .footer { text-align: center; color: #999; font-size: 10px; margin-top: 20px; }
        .status-pending { color: #d97706; font-weight: bold; }
        .status-completed { color: #059669; font-weight: bold; }
        .status-cancelled { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Listado de Pedidos - ShutStore</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->user->name }}</td>
                    <td>${{ number_format($o->total, 2) }}</td>
                    <td class="status-{{ $o->status }}">{{ ucfirst($o->status) }}</td>
                    <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Generado el {{ now()->format('d/m/Y H:i') }} - ShutStore</div>
</body>
</html>
