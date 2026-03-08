@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline mb-4 inline-block">
        ← 商品一覧に戻る
    </a>

    <div class="bg-white rounded-xl shadow overflow-hidden md:flex">
        <div class="md:w-1/2 bg-gray-100 flex items-center justify-center min-h-64">
            <img src="{{ asset('storage/' . $product->image_path) }}"
                 alt="{{ $product->name }}"
                 class="object-cover w-full h-64 md:h-full">
        </div>

        <div class="md:w-1/2 p-6 flex flex-col">
            <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
            <p class="text-3xl font-bold text-indigo-600 mb-4">
                ¥{{ number_format($product->price) }}
            </p>

            @if ($product->stock > 0)
                <p class="text-sm text-green-600 mb-4">在庫あり（残り {{ $product->stock }} 点）</p>
            @else
                <p class="text-sm text-red-500 mb-4">在庫なし</p>
            @endif

            <p class="text-gray-700 text-sm leading-relaxed mb-6">{{ $product->description }}</p>

            <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="flex items-center gap-3 mb-4">
                    <label for="quantity" class="text-sm font-medium">数量:</label>
                    <input type="number" id="quantity" name="quantity" value="1"
                           min="1" max="{{ $product->stock }}"
                           {{ $product->stock === 0 ? 'disabled' : '' }}
                           class="w-20 border border-gray-300 rounded px-2 py-1 text-sm
                                  disabled:bg-gray-100 disabled:text-gray-400">
                </div>
                <button type="submit"
                        {{ $product->stock === 0 ? 'disabled' : '' }}
                        class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold
                               hover:bg-indigo-700 transition
                               disabled:bg-gray-300 disabled:cursor-not-allowed disabled:text-gray-500">
                    @if ($product->stock === 0)
                        在庫なし
                    @else
                        カートに追加
                    @endif
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
