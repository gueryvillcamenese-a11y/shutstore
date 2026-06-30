<h2>MÉTRICAS GENERALES</h2>
<table>
    <tr><td>Ventas Totales</td><td>${{ number_format($metrics['totalSales'], 2) }}</td></tr>
    <tr><td>Pedidos</td><td>{{ $metrics['ordersCount'] }}</td></tr>
    <tr><td>Ticket Promedio</td><td>${{ number_format($metrics['averageTicket'], 2) }}</td></tr>
</table>

<br>

<h2>PRODUCTOS</h2>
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
                <td>{{ number_format($p->price, 2) }}</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->barcode }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
