<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'        => 'required|string|max:255',
            'customer_email'       => 'required|email|max:255',
            'shipping_address'     => 'required|string|max:255',
            'shipping_city'        => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:20',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name'        => 'お名前',
            'customer_email'       => 'メールアドレス',
            'shipping_address'     => '住所',
            'shipping_city'        => '都市',
            'shipping_postal_code' => '郵便番号',
        ];
    }
}
