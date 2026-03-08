<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $cartItems = [];
        $grandTotal = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $lineTotal = $item['price'] * $item['qty'];
                $cartItems[] = [
                    'product'   => $product,
                    'qty'       => $item['qty'],
                    'unitPrice' => $item['price'],
                    'lineTotal' => $lineTotal,
                ];
                $grandTotal += $lineTotal;
            }
        }

        return view('cart.index', compact('cartItems', 'grandTotal'));
    }

    public function store(Request $request)
    {
        $product = Product::findOrFail($request->input('product_id'));

        $existingQty = session("cart.{$product->id}.qty", 0);
        $addQty = (int) $request->input('quantity', 1);
        $newQty = $existingQty + $addQty;

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($product, $existingQty) {
                    if ($existingQty + (int) $value > $product->stock) {
                        $fail("在庫数を超えています。（残り在庫: {$product->stock}）");
                    }
                },
            ],
        ]);

        session()->put("cart.{$product->id}", [
            'qty'   => $newQty,
            'price' => $product->price,
        ]);

        return redirect()->route('cart.index')
            ->with('success', "「{$product->name}」をカートに追加しました。");
    }

    public function update(Request $request, int $productId)
    {
        $product = Product::findOrFail($productId);

        $request->validate([
            'quantity' => "required|integer|min:1|max:{$product->stock}",
        ]);

        session()->put("cart.{$productId}.qty", (int) $request->input('quantity'));

        return redirect()->route('cart.index')
            ->with('success', 'カートを更新しました。');
    }

    public function destroy(int $productId)
    {
        session()->forget("cart.{$productId}");

        return redirect()->route('cart.index')
            ->with('success', 'カートから削除しました。');
    }
}
