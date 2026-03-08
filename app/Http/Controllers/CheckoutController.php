<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'カートが空です。先に商品をカートに追加してください。');
        }

        $cartItems = $this->buildCartItems($cart);
        $grandTotal = array_sum(array_column($cartItems, 'lineTotal'));

        return view('checkout.index', compact('cartItems', 'grandTotal'));
    }

    public function store(CheckoutRequest $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'カートが空です。');
        }

        try {
            $order = DB::transaction(function () use ($cart, $request) {
                $totalAmount = 0;
                $lineItems = [];

                foreach ($cart as $productId => $item) {
                    $product = Product::where('id', $productId)
                        ->where('stock', '>=', $item['qty'])
                        ->lockForUpdate()
                        ->first();

                    if (! $product) {
                        throw new \RuntimeException("在庫が不足しています。カートをご確認ください。");
                    }

                    $product->decrement('stock', $item['qty']);

                    $lineTotal = $item['price'] * $item['qty'];
                    $totalAmount += $lineTotal;

                    $lineItems[] = [
                        'product_id'   => $productId,
                        'product_name' => $product->name,
                        'unit_price'   => $item['price'],
                        'quantity'     => $item['qty'],
                        'line_total'   => $lineTotal,
                    ];
                }

                $order = Order::create([
                    'order_number'         => '',
                    'customer_name'        => $request->customer_name,
                    'customer_email'       => $request->customer_email,
                    'shipping_address'     => $request->shipping_address,
                    'shipping_city'        => $request->shipping_city,
                    'shipping_postal_code' => $request->shipping_postal_code,
                    'total_amount'         => $totalAmount,
                ]);

                $order->update([
                    'order_number' => 'ORD-' . date('Ymd') . '-' . str_pad($order->id, 4, '0', STR_PAD_LEFT),
                ]);

                foreach ($lineItems as $line) {
                    $order->orderItems()->create($line);
                }

                return $order;
            });

            session()->forget('cart');

            return redirect()->route('checkout.confirmation', $order)
                ->with('success', 'ご注文ありがとうございます！');

        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')
                ->with('error', $e->getMessage());
        }
    }

    public function confirmation(Order $order)
    {
        $order->load('orderItems');
        return view('checkout.confirmation', compact('order'));
    }

    private function buildCartItems(array $cart): array
    {
        $items = [];
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = [
                    'product'   => $product,
                    'qty'       => $item['qty'],
                    'unitPrice' => $item['price'],
                    'lineTotal' => $item['price'] * $item['qty'],
                ];
            }
        }
        return $items;
    }
}
