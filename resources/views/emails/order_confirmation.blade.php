<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmación de Pedido - ShutStore</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: 1px;
        }
        .header span {
            color: #22d3ee;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1e293b;
        }
        .details-grid {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
            font-size: 13px;
        }
        .details-grid td {
            padding: 6px 0;
            vertical-align: top;
        }
        .details-title {
            font-weight: bold;
            color: #64748b;
            width: 30%;
        }
        .details-value {
            color: #334155;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            font-size: 13px;
        }
        .items-table th, .items-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 10px;
            text-align: left;
        }
        .items-table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        .items-table td {
            color: #334155;
        }
        .total-row td {
            border-top: 2px solid #cbd5e1;
            border-bottom: none;
            font-weight: bold;
            font-size: 15px;
            color: #0f172a;
            padding-top: 15px;
        }
        .total-price {
            color: #0891b2 !important;
            font-size: 18px !important;
            font-weight: 900;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>SHUT<span>STORE</span></h1>
        <p style="margin: 5px 0 0 0; font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px;">Comprobante de Pedido</p>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="greeting">¡Hola, {{ $order->user->name }}!</div>
        <p style="font-size: 14px; line-height: 1.5; color: #475569; margin: 0 0 20px 0;">
            Muchas gracias por tu compra en ShutStore. Hemos registrado tu pedido de artículos deportivos correctamente. 
            A continuación encontrarás el detalle de tu orden:
        </p>

        <!-- Order Information Table -->
        <table class="details-grid">
            <tr>
                <td class="details-title">Código de Pedido:</td>
                <td class="details-value" style="font-weight: bold; color: #0f172a;">#{{ $order->id }}</td>
            </tr>
            <tr>
                <td class="details-title">Fecha del Pedido:</td>
                <td class="details-value">{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="details-title">Dirección de Envío:</td>
                <td class="details-value">{{ $order->address }}</td>
            </tr>
            <tr>
                <td class="details-title">Teléfono de Contacto:</td>
                <td class="details-value">{{ $order->phone }}</td>
            </tr>
            <tr>
                <td class="details-title">Método de Pago:</td>
                <td class="details-value" style="font-weight: bold; color: #0891b2;">Pago Contra Entrega</td>
            </tr>
        </table>

        <!-- Purchased Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Artículo Deportivo</th>
                    <th style="text-align: center;">Cantidad</th>
                    <th style="text-align: right;">Precio</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->products as $product)
                    <tr>
                        <td style="font-weight: 600; color: #1e293b;">{{ $product->name }}</td>
                        <td style="text-align: center;">{{ $product->pivot->quantity }}</td>
                        <td style="text-align: right; color: #64748b;">${{ number_format($product->pivot->price, 2) }}</td>
                        <td style="text-align: right; font-weight: bold;">${{ number_format($product->pivot->price * $product->pivot->quantity, 2) }}</td>
                    </tr>
                @endforeach
                
                <!-- Total row -->
                <tr class="total-row">
                    <td colspan="3" style="text-align: right; text-transform: uppercase; font-size: 11px; tracking: 1px;">Total a pagar:</td>
                    <td class="total-price" style="text-align: right;">${{ number_format($order->total, 2) }}</td>
                </tr>
            </tbody>
        </table>
        
        <p style="font-size: 12px; line-height: 1.5; color: #64748b; margin-top: 30px; padding: 15px; border-radius: 8px; background-color: #f0fdfa; border: 1px solid #ccfbf1;">
            <strong>Nota de Entrega:</strong> Al ser una modalidad de Pago Contra Entrega, uno de nuestros repartidores se comunicará contigo al teléfono brindado para coordinar el horario de visita y entrega del equipamiento.
        </p>
    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; {{ date('Y') }} ShutStore. Todos los derechos reservados.<br>
        Materia: Diseño y Programación Web II - Examen Final CATEC
    </div>
</div>

</body>
</html>
