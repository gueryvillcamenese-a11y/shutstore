<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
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
                <td>{{ $p->description }}</td>
                <td>{{ number_format($p->price, 2) }}</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->barcode }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
