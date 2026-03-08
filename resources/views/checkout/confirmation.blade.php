@extends('layouts.app')

@section('title', 'ご注文確認')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow p-8 text-center mb-6">
        <div class="text-green-500 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold mb-2">ご注文ありがとうございます！</h1>
        <p class="text-gray-600 text-sm">注文番号: <span class="font-mono font-bold text-indigo-600">{{ $order->order_number }}</span></p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">お届け先</h2>
        <dl class="grid grid-cols-3 gap-2 text-sm">
            <dt class="text-gray-500 col-span-1">お名前</dt>
            <dd class="col-span-2">{{ $order->customer_name }}</dd>

            <dt class="text-gray-500 col-span-1">メール</dt>
            <dd class="col-span-2">{{ $order->customer_email }}</dd>

            <dt class="text-gray-500 col-span-1">住所</dt>
            <dd class="col-span-2">
                〒{{ $order->shipping_postal_code }}<br>
                {{ $order->shipping_city }} {{ $order->shipping_address }}
            </dd>
        </dl>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden mb-6">
        <h2 class="text-lg font-semibold p-6 pb-3">注文内容</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-6 py-2 font-medium text-gray-600">商品</th>
                        <th class="text-right px-4 py-2 font-medium text-gray-600">単価</th>
                        <th class="text-center px-4 py-2 font-medium text-gray-600">数量</th>
                        <th class="text-right px-6 py-2 font-medium text-gray-600">小計</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($order->orderItems as $item)
                    <tr>
                        <td class="px-6 py-3">{{ $item->product_name }}</td>
                        <td class="px-4 py-3 text-right">¥{{ number_format($item->unit_price) }}</td>
                        <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                        <td class="px-6 py-3 text-right font-medium">¥{{ number_format($item->line_total) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t">
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right font-semibold">合計</td>
                        <td class="px-6 py-3 text-right font-bold text-indigo-600 text-base">
                            ¥{{ number_format($order->total_amount) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('products.index') }}"
           class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
            買い物を続ける
        </a>
    </div>
</div>
@endsection
