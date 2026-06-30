<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the administrator dashboard.
     */
    public function index(): View
    {
        $metrics = $this->getBusinessMetrics();

        return view('admin.dashboard', compact('metrics'));
    }

    /**
     * Display a print-ready report page.
     */
    public function printReport(): View
    {
        $metrics = $this->getBusinessMetrics();

        return view('admin.reports.print', compact('metrics'));
    }

    /**
     * Core logic to compute business performance statistics.
     */
    private function getBusinessMetrics(): array
    {
        // 1. Total revenues (not cancelled)
        $totalSales = (float) Order::where('status', '!=', 'cancelled')->sum('total');

        // 2. Volume of orders (not cancelled)
        $ordersCount = Order::where('status', '!=', 'cancelled')->count();

        // 3. Average ticket size
        $averageTicket = $ordersCount > 0 ? $totalSales / $ordersCount : 0.0;

        // 4. Critical Stock Warnings
        $lowStockProducts = Product::where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->get();

        // 5. Best Selling Items
        $topProducts = Product::select('products.*')
            ->selectRaw('SUM(order_product.quantity) as total_qty_sold')
            ->selectRaw('SUM(order_product.quantity * order_product.price) as total_revenue_generated')
            ->join('order_product', 'products.id', '=', 'order_product.product_id')
            ->join('orders', 'orders.id', '=', 'order_product.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.barcode', 'products.image_path', 'products.created_at', 'products.updated_at')
            ->orderByDesc('total_qty_sold')
            ->limit(5)
            ->get();

        // 6. Trend data for last 7 days (to render dynamic SVG chart)
        $rawTrend = Order::where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('strftime("%Y-%m-%d", created_at) as order_date, SUM(total) as daily_total')
            ->groupBy('order_date')
            ->orderBy('order_date', 'asc')
            ->get()
            ->pluck('daily_total', 'order_date');

        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $carbonDate = now()->subDays($i);
            $dbKey = $carbonDate->format('Y-m-d');
            $label = $carbonDate->format('d/M'); // e.g. "29/Jun"

            $chartData[] = [
                'label' => $label,
                'amount' => (float) ($rawTrend[$dbKey] ?? 0.00),
            ];
        }

        // Calculate max sales to scale chart height
        $maxSales = collect($chartData)->max('amount');
        $maxSales = $maxSales > 0 ? $maxSales : 100.0; // fallback height scale

        return [
            'totalSales' => $totalSales,
            'ordersCount' => $ordersCount,
            'averageTicket' => $averageTicket,
            'lowStockProducts' => $lowStockProducts,
            'topProducts' => $topProducts,
            'chartData' => $chartData,
            'maxSales' => $maxSales,
            'generatedAt' => now()->format('d/m/Y H:i:s'),
        ];
    }
}
