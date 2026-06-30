<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of client's own orders.
     */
    public function clientIndex(): View
    {
        $orders = Auth::user()->orders()
            ->with('products')
            ->orderBy('id', 'desc')
            ->get();

        return view('shop.orders', compact('orders'));
    }

    /**
     * Cancel a pending client order and restore inventory stocks.
     */
    public function clientCancel(Order $order): RedirectResponse
    {
        // Safety checks
        if ($order->user_id !== Auth::id()) {
            abort(403, 'No estás autorizado para realizar esta acción.');
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Solo se pueden cancelar pedidos en estado pendiente.');
        }

        try {
            DB::transaction(function () use ($order) {
                // Update order status
                $order->update(['status' => 'cancelled']);

                // Restore stocks
                foreach ($order->products as $product) {
                    $product->increment('stock', $product->pivot->quantity);
                }
            });

            return back()->with('success', 'El pedido ha sido cancelado con éxito y el inventario ha sido restablecido.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al cancelar el pedido: '.$e->getMessage());
        }
    }

    /**
     * Display a listing of all orders for Admin.
     */
    public function adminIndex(Request $request): View
    {
        $query = Order::with(['user', 'products']);

        // Filter by status if provided
        if ($request->filled('status') && in_array($request->status, ['pending', 'completed', 'cancelled'])) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Update order status (Admin) and restore stock if cancelled.
     */
    public function adminUpdateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'in:pending,completed,cancelled'],
        ]);

        $newStatus = $request->input('status');
        $oldStatus = $order->status;

        if ($newStatus === $oldStatus) {
            return back()->with('success', 'El estado del pedido no ha variado.');
        }

        try {
            DB::transaction(function () use ($order, $newStatus, $oldStatus) {
                // Update status
                $order->update(['status' => $newStatus]);

                // If transitioned TO cancelled, restore stocks
                if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                    foreach ($order->products as $product) {
                        $product->increment('stock', $product->pivot->quantity);
                    }
                }
                // If transitioned FROM cancelled to something else (e.g. pending/completed), reduce stocks again
                elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                    foreach ($order->products as $product) {
                        if ($product->stock < $product->pivot->quantity) {
                            throw new \Exception("Stock insuficiente para reactivar el pedido. Artículo: {$product->name}");
                        }
                        $product->decrement('stock', $product->pivot->quantity);
                    }
                }
            });

            return back()->with('success', "El estado del pedido #{$order->id} se ha actualizado a '{$newStatus}' con éxito.");

        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar el estado: '.$e->getMessage());
        }
    }
}
