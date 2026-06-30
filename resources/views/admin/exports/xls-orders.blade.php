<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Email</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Fecha</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->user->name }}</td>
                <td>{{ $o->user->email }}</td>
                <td>{{ number_format($o->total, 2) }}</td>
                <td>{{ ucfirst($o->status) }}</td>
                <td>{{ $o->address }}</td>
                <td>{{ $o->phone }}</td>
                <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
