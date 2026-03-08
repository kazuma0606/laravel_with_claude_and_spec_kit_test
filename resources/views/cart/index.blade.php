@extends('layouts.app')

@section('title', 'カート')

@section('content')
<h1 class="text-2xl font-bold mb-6">ショッピングカート</h1>

@if (empty($cartItems))
    <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
        <p class="mb-4">カートに商品がありません。</p>
        <a href="{{ route('products.index') }}" class="text-indigo-600 hover:underline">商品一覧に戻る</a>
    </div>
@else
    <div class="bg-white rounded-xl shadow overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-4 py-3 font-medium text-gray-600">商品</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">単価</th>
                        <th class="text-center px-4 py-3 font-medium text-gray-600">数量</th>
                        <th class="text-right px-4 py-3 font-medium text-gray-600">小計</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($cartItems as $item)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $item['product']->image_path) }}"
                                     alt="{{ $item['product']->name }}"
                                     class="w-12 h-12 object-cover rounded">
                                <a href="{{ route('products.show', $item['product']) }}"
                                   class="hover:text-indigo-600 font-medium">
                                    {{ $item['product']->name }}
                                </a>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">¥{{ number_format($item['unitPrice']) }}</td>
                        <td class="px-4 py-3 text-center">
                            <form action="{{ route('cart.update', $item['product']->id) }}" method="POST"
                                  class="flex items-center justify-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item['qty'] }}"
                                       min="1" max="{{ $item['product']->stock }}"
                                       class="w-16 border border-gray-300 rounded px-2 py-1 text-center text-sm">
                                <button type="submit"
                                        class="text-xs text-indigo-600 hover:text-indigo-800">更新</button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right font-medium">¥{{ number_format($item['lineTotal']) }}</td>
                        <td class="px-4 py-3 text-center">
                            <form action="{{ route('cart.destroy', $item['product']->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-xs text-red-500 hover:text-red-700">削除</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right font-semibold">合計</td>
                        <td class="px-4 py-3 text-right font-bold text-lg text-indigo-600">
                            ¥{{ number_format($grandTotal) }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline">
            ← 買い物を続ける
        </a>
        <a href="{{ route('checkout.index') }}"
           class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
            レジへ進む →
        </a>
    </div>
@endif
@endsection
