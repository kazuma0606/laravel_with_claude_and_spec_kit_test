@extends('layouts.app')

@section('title', '商品一覧')

@section('content')
<h1 class="text-2xl font-bold mb-6">商品一覧</h1>

@if ($products->isEmpty())
    <p class="text-gray-500">商品はまだ登録されていません。</p>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($products as $product)
        <a href="{{ route('products.show', $product) }}"
           class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden flex flex-col">
            <div class="bg-gray-100 h-48 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('storage/' . $product->image_path) }}"
                     alt="{{ $product->name }}"
                     class="object-cover w-full h-full">
            </div>
            <div class="p-4 flex flex-col flex-1">
                <h2 class="font-semibold text-base mb-1 line-clamp-2">{{ $product->name }}</h2>
                <p class="text-indigo-600 font-bold text-lg mt-auto">
                    ¥{{ number_format($product->price) }}
                </p>
                @if ($product->stock === 0)
                    <span class="text-xs text-red-500 mt-1">在庫なし</span>
                @endif
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
@endif
@endsection
