<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Productos - ShutStore</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4f46e5; color: white; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9fafb; }
        .footer { text-align: center; color: #999; font-size: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Catálogo de Productos - ShutStore</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Código Barras</th>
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
    <div class="footer">Generado el {{ now()->format('d/m/Y H:i') }} - ShutStore</div>
</body>
</html>
