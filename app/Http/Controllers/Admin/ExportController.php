<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Response;

class ExportController extends Controller
{
    // -------- PRODUCTOS --------

    public function productsCsv()
    {
        $products = Product::orderBy('name')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="productos.csv"',
        ];

        $callback = function () use ($products) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Nombre', 'Descripcion', 'Precio', 'Stock', 'Codigo Barras']);

            foreach ($products as $p) {
                fputcsv($output, [
                    $p->id,
                    $p->name,
                    $p->description,
                    number_format($p->price, 2),
                    $p->stock,
                    $p->barcode,
                ]);
            }

            fclose($output);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function productsXls()
    {
        $products = Product::orderBy('name')->get();

        $html = view('admin.exports.xls-products', compact('products'))->render();

        return Response::make($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="productos.xls"',
        ]);
    }

    public function productsPdf()
    {
        $products = Product::orderBy('name')->get();

        $html = view('admin.exports.pdf-products', compact('products'))->render();

        return $this->downloadPdf($html, 'productos.pdf');
    }

    // -------- PEDIDOS --------

    public function ordersCsv()
    {
        $orders = Order::with('user', 'products')->orderByDesc('created_at')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="pedidos.csv"',
        ];

        $callback = function () use ($orders) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Cliente', 'Email', 'Total', 'Estado', 'Direccion', 'Telefono', 'Fecha']);

            foreach ($orders as $o) {
                fputcsv($output, [
                    $o->id,
                    $o->user->name,
                    $o->user->email,
                    number_format($o->total, 2),
                    ucfirst($o->status),
                    $o->address,
                    $o->phone,
                    $o->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($output);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function ordersXls()
    {
        $orders = Order::with('user', 'products')->orderByDesc('created_at')->get();

        $html = view('admin.exports.xls-orders', compact('orders'))->render();

        return Response::make($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="pedidos.xls"',
        ]);
    }

    public function ordersPdf()
    {
        $orders = Order::with('user', 'products')->orderByDesc('created_at')->get();

        $html = view('admin.exports.pdf-orders', compact('orders'))->render();

        return $this->downloadPdf($html, 'pedidos.pdf');
    }

    // -------- REPORTE GENERAL --------

    public function reportCsv()
    {
        $products = Product::orderBy('name')->get();
        $metrics = $this->getMetrics();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="reporte_general.csv"',
        ];

        $callback = function () use ($metrics, $products) {
            $output = fopen('php://output', 'w');

            fputcsv($output, ['METRICAS GENERALES']);
            fputcsv($output, ['Ventas Totales', '$'.number_format($metrics['totalSales'], 2)]);
            fputcsv($output, ['Pedidos', $metrics['ordersCount']]);
            fputcsv($output, ['Ticket Promedio', '$'.number_format($metrics['averageTicket'], 2)]);
            fputcsv($output, ['']);
            fputcsv($output, ['PRODUCTOS']);
            fputcsv($output, ['ID', 'Nombre', 'Precio', 'Stock', 'Codigo Barras']);

            foreach ($products as $p) {
                fputcsv($output, [$p->id, $p->name, number_format($p->price, 2), $p->stock, $p->barcode]);
            }

            fclose($output);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function reportXls()
    {
        $products = Product::orderBy('name')->get();
        $metrics = $this->getMetrics();

        $html = view('admin.exports.xls-report', compact('metrics', 'products'))->render();

        return Response::make($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="reporte_general.xls"',
        ]);
    }

    public function reportPdf()
    {
        $products = Product::orderBy('name')->get();
        $metrics = $this->getMetrics();

        $html = view('admin.exports.pdf-report', compact('metrics', 'products'))->render();

        return $this->downloadPdf($html, 'reporte_general.pdf');
    }

    private function downloadPdf(string $html, string $filename)
    {
        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return Response::make($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function getMetrics(): array
    {
        $totalSales = (float) Order::where('status', '!=', 'cancelled')->sum('total');
        $ordersCount = Order::where('status', '!=', 'cancelled')->count();
        $averageTicket = $ordersCount > 0 ? $totalSales / $ordersCount : 0.0;

        return [
            'totalSales' => $totalSales,
            'ordersCount' => $ordersCount,
            'averageTicket' => $averageTicket,
        ];
    }
}
