<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $imageRule = $this->isMethod('PUT') || $this->isMethod('PATCH')
            ? 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048'
            : 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048';

        return [
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|integer|min:1',
            'stock'       => 'required|integer|min:0',
            'image'       => $imageRule,
        ];
    }

    public function attributes(): array
    {
        return [
            'name'        => '商品名',
            'description' => '説明',
            'price'       => '価格',
            'stock'       => '在庫数',
            'image'       => '画像',
        ];
    }
}
