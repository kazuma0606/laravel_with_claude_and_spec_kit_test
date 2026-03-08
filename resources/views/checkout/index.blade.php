@extends('layouts.app')

@section('title', 'ご注文手続き')

@section('content')
<h1 class="text-2xl font-bold mb-6">ご注文手続き</h1>

<div class="lg:flex gap-8">
    {{-- Checkout Form --}}
    <div class="lg:w-2/3">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">お届け先情報</h2>

            <form action="{{ route('checkout.store') }}" method="POST" novalidate>
                @csrf

                <div class="space-y-4">
                    <div>
                        <label for="customer_name" class="block text-sm font-medium mb-1">
                            お名前 <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="customer_name" name="customer_name"
                               value="{{ old('customer_name') }}"
                               class="w-full border @error('customer_name') border-red-400 @else border-gray-300 @enderror
                                      rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('customer_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_email" class="block text-sm font-medium mb-1">
                            メールアドレス <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="customer_email" name="customer_email"
                               value="{{ old('customer_email') }}"
                               class="w-full border @error('customer_email') border-red-400 @else border-gray-300 @enderror
                                      rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('customer_email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="shipping_postal_code" class="block text-sm font-medium mb-1">
                            郵便番号 <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="shipping_postal_code" name="shipping_postal_code"
                               value="{{ old('shipping_postal_code') }}"
                               placeholder="000-0000"
                               class="w-40 border @error('shipping_postal_code') border-red-400 @else border-gray-300 @enderror
                                      rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('shipping_postal_code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="shipping_city" class="block text-sm font-medium mb-1">
                            都道府県・市区町村 <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="shipping_city" name="shipping_city"
                               value="{{ old('shipping_city') }}"
                               class="w-full border @error('shipping_city') border-red-400 @else border-gray-300 @enderror
                                      rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('shipping_city')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="shipping_address" class="block text-sm font-medium mb-1">
                            番地・建物名 <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="shipping_address" name="shipping_address"
                               value="{{ old('shipping_address') }}"
                               class="w-full border @error('shipping_address') border-red-400 @else border-gray-300 @enderror
                                      rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @error('shipping_address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                        class="mt-6 w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold
                               hover:bg-indigo-700 transition">
                    注文を確定する
                </button>
            </form>
        </div>
    </div>

    {{-- Order Summary --}}
    <div class="lg:w-1/3 mt-6 lg:mt-0">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">注文内容</h2>
            <div class="space-y-3 text-sm">
                @foreach ($cartItems as $item)
                <div class="flex justify-between">
                    <span class="text-gray-700">{{ $item['product']->name }} × {{ $item['qty'] }}</span>
                    <span class="font-medium">¥{{ number_format($item['lineTotal']) }}</span>
                </div>
                @endforeach
            </div>
            <div class="border-t mt-4 pt-4 flex justify-between font-bold text-base">
                <span>合計</span>
                <span class="text-indigo-600">¥{{ number_format($grandTotal) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
