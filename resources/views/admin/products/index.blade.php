@extends('layouts.app')

@section('title', '商品管理')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">商品管理</h1>
    <a href="{{ route('admin.products.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
        + 新商品を追加
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">画像</th>
                    <th class="text-left px-4 py-3 font-medium text-gray-600">商品名</th>
                    <th class="text-right px-4 py-3 font-medium text-gray-600">価格</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">在庫</th>
                    <th class="text-center px-4 py-3 font-medium text-gray-600">操作</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($products as $product)
                <tr>
                    <td class="px-4 py-3">
                        <img src="{{ asset('storage/' . $product->image_path) }}"
                             alt="{{ $product->name }}"
                             class="w-12 h-12 object-cover rounded">
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                    <td class="px-4 py-3 text-right">¥{{ number_format($product->price) }}</td>
                    <td class="px-4 py-3 text-center">
                        @if ($product->stock === 0)
                            <span class="text-red-500">在庫なし</span>
                        @else
                            {{ $product->stock }}
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-3">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-indigo-600 hover:text-indigo-800">編集</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('本当に削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">削除</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-400">商品がまだ登録されていません。</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($products->hasPages())
    <div class="px-4 py-4 border-t">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
