@extends('layouts.app')

@section('title', '商品を編集')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-sm text-indigo-600 hover:underline">← 商品一覧</a>
        <h1 class="text-2xl font-bold">商品を編集</h1>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium mb-1">
                        商品名 <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $product->name) }}"
                           class="w-full border @error('name') border-red-400 @else border-gray-300 @enderror
                                  rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium mb-1">
                        説明 <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full border @error('description') border-red-400 @else border-gray-300 @enderror
                                     rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">{{ old('description', $product->description) }}</textarea>
                    @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-medium mb-1">
                            価格（円単位） <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="price" name="price"
                               value="{{ old('price', $product->price) }}"
                               min="1"
                               class="w-full border @error('price') border-red-400 @else border-gray-300 @enderror
                                      rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-medium mb-1">
                            在庫数 <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="stock" name="stock"
                               value="{{ old('stock', $product->stock) }}"
                               min="0"
                               class="w-full border @error('stock') border-red-400 @else border-gray-300 @enderror
                                      rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('stock')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">現在の画像</label>
                    <img src="{{ asset('storage/' . $product->image_path) }}"
                         alt="{{ $product->name }}"
                         class="w-32 h-32 object-cover rounded-lg border mb-3">

                    <label for="image" class="block text-sm font-medium mb-1">
                        新しい画像（変更する場合のみアップロード）
                    </label>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full border @error('image') border-red-400 @else border-gray-300 @enderror
                                  rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF, WebP — 最大2MB</p>
                    @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                    更新する
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="border border-gray-300 text-gray-700 px-6 py-2 rounded-lg text-sm hover:bg-gray-50 transition">
                    キャンセル
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
