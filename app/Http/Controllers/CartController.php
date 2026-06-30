<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the sports shop catalog with search and filters.
     */
    public function shopIndex(Request $request): View
    {
        $query = Product::query();

        // Search by name or description
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        // Filter by stock availability
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        $products = $query->orderBy('name', 'asc')->paginate(9);

        return view('shop.index', compact('products'));
    }

    /**
     * Display the cart index page.
     */
    public function cartIndex(): View
    {
        $cart = session('cart', []);
        $total = $this->getCartTotal();

        return view('shop.cart', compact('cart', 'total'));
    }

    /**
     * Add a product to the cart (AJAX / Fetch).
     */
    public function cartAdd(Request $request): JsonResponse
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);

        if ($quantity <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'La cantidad debe ser mayor a cero.',
            ], 422);
        }

        $product = Product::find($productId);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'El producto solicitado no existe.',
            ], 404);
        }

        // Check if there is enough stock
        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => "Stock insuficiente. Solo quedan {$product->stock} unidades disponibles.",
            ], 422);
        }

        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $newQuantity = $cart[$productId]['quantity'] + $quantity;
            if ($product->stock < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => "No puedes agregar esa cantidad. Ya tienes {$cart[$productId]['quantity']} en el carrito y el stock total es {$product->stock}.",
                ], 422);
            }
            $cart[$productId]['quantity'] = $newQuantity;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => $quantity,
                'image_path' => $product->image_path,
                'stock' => $product->stock,
            ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'success' => true,
            'message' => '¡Producto agregado al carrito con éxito!',
            'cart_count' => $this->getCartItemsCount(),
        ]);
    }

    /**
     * Update product quantity in cart (AJAX / Fetch).
     */
    public function cartUpdate(Request $request): JsonResponse
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity');

        if ($quantity <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'La cantidad debe ser de al menos 1 unidad.',
            ], 422);
        }

        $product = Product::find($productId);
        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'El producto no existe.',
            ], 404);
        }

        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => "Stock insuficiente. Solo quedan {$product->stock} unidades.",
            ], 422);
        }

        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            session(['cart' => $cart]);

            $subtotal = $cart[$productId]['price'] * $quantity;
            $total = $this->getCartTotal();

            return response()->json([
                'success' => true,
                'message' => 'Cantidad actualizada.',
                'cart_count' => $this->getCartItemsCount(),
                'subtotal' => number_format($subtotal, 2),
                'total' => number_format($total, 2),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'El producto no está en el carrito.',
        ], 404);
    }

    /**
     * Remove product from cart (AJAX / Fetch).
     */
    public function cartRemove(Request $request): JsonResponse
    {
        $productId = $request->input('product_id');
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);

            $total = $this->getCartTotal();

            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado del carrito.',
                'cart_count' => $this->getCartItemsCount(),
                'total' => number_format($total, 2),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'El producto no está en el carrito.',
        ], 404);
    }

    /**
     * Show the checkout page.
     */
    public function checkout(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío. Agrega productos antes de realizar el checkout.');
        }

        $total = $this->getCartTotal();

        return view('shop.checkout', compact('cart', 'total'));
    }

    /**
     * Process checkout purchase (Transactional).
     */
    public function processCheckout(CheckoutRequest $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        try {
            DB::transaction(function () use ($request, $cart) {
                // 1. Verify stocks before executing database writes
                foreach ($cart as $productId => $item) {
                    $product = Product::lockForUpdate()->find($productId);

                    if (! $product || $product->stock < $item['quantity']) {
                        throw new \Exception('Stock insuficiente para: '.($product ? $product->name : 'Producto no identificado'));
                    }
                }

                // 2. Create Order
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'total' => $this->getCartTotal(),
                    'status' => 'pending',
                    'address' => $request->input('address'),
                    'phone' => $request->input('phone'),
                ]);

                // 3. Attach products, reduce stock
                foreach ($cart as $productId => $item) {
                    $product = Product::find($productId);

                    // Attach to pivot table
                    $order->products()->attach($productId, [
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);

                    // Deduct stock
                    $product->decrement('stock', $item['quantity']);
                }

                // 4. Clear cart
                session()->forget('cart');

                // 5. Send order confirmation email
                try {
                    Mail::to($request->user())->send(new OrderConfirmation($order));
                } catch (\Exception $e) {
                    // Fail silently so the database transaction is not rolled back if email server configuration fails
                    logger()->error('Error enviando correo de confirmación: '.$e->getMessage());
                }
            });

            return redirect()->route('shop.orders')
                ->with('success', '¡Pedido realizado con éxito! Tu orden de compra ha sido generada.');

        } catch (\Exception $e) {
            return redirect()->route('cart.index')
                ->with('error', 'Error al procesar el pedido: '.$e->getMessage());
        }
    }

    /**
     * Helper to get total cost of products in cart.
     */
    private function getCartTotal(): float
    {
        $cart = session('cart', []);
        $total = 0.0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    /**
     * Helper to get number of items in cart.
     */
    private function getCartItemsCount(): int
    {
        return count(session('cart', []));
    }
}
