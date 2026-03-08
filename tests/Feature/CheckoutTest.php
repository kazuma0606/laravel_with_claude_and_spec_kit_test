<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $attrs = []): Product
    {
        return Product::create(array_merge([
            'name'        => 'テスト商品',
            'description' => '説明',
            'price'       => 2000,
            'stock'       => 10,
            'image_path'  => 'products/placeholder.jpg',
        ], $attrs));
    }

    private function validCheckoutData(): array
    {
        return [
            'customer_name'        => '山田 太郎',
            'customer_email'       => 'taro@example.com',
            'shipping_address'     => '渋谷区渋谷1-1-1',
            'shipping_city'        => '東京都',
            'shipping_postal_code' => '150-0002',
        ];
    }

    public function test_checkout_page_redirects_when_cart_empty(): void
    {
        $response = $this->get(route('checkout.index'));
        $response->assertRedirect(route('cart.index'));
    }

    public function test_checkout_page_shows_form_with_cart_items(): void
    {
        $product = $this->makeProduct();

        $response = $this->withSession(['cart' => [
            $product->id => ['qty' => 2, 'price' => 2000],
        ]])->get(route('checkout.index'));

        $response->assertStatus(200);
        $response->assertSee($product->name);
    }

    public function test_checkout_form_shows_validation_errors_for_missing_fields(): void
    {
        $product = $this->makeProduct();

        $response = $this->withSession(['cart' => [
            $product->id => ['qty' => 1, 'price' => 2000],
        ]])->post(route('checkout.store'), []);

        $response->assertSessionHasErrors([
            'customer_name',
            'customer_email',
            'shipping_address',
            'shipping_city',
            'shipping_postal_code',
        ]);
    }

    public function test_successful_checkout_creates_order_and_decrements_stock(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $response = $this->withSession(['cart' => [
            $product->id => ['qty' => 2, 'price' => 2000],
        ]])->post(route('checkout.store'), $this->validCheckoutData());

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.confirmation', $order));

        $this->assertEquals(1, Order::count());
        $this->assertEquals(1, $order->orderItems()->count());
        $this->assertEquals(2, $order->orderItems()->first()->quantity);
        $this->assertEquals(4000, $order->total_amount);

        $product->refresh();
        $this->assertEquals(3, $product->stock);

        $this->assertNull(session('cart'));
    }

    public function test_checkout_fails_gracefully_when_stock_insufficient_at_order_time(): void
    {
        $product = $this->makeProduct(['stock' => 1]);

        $response = $this->withSession(['cart' => [
            $product->id => ['qty' => 5, 'price' => 2000],
        ]])->post(route('checkout.store'), $this->validCheckoutData());

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
        $this->assertEquals(0, Order::count());
        $product->refresh();
        $this->assertEquals(1, $product->stock);
    }

    public function test_order_confirmation_page_shows_order_details(): void
    {
        $product = $this->makeProduct();

        $this->withSession(['cart' => [
            $product->id => ['qty' => 1, 'price' => 2000],
        ]])->post(route('checkout.store'), $this->validCheckoutData());

        $order = Order::first();

        $response = $this->get(route('checkout.confirmation', $order));
        $response->assertStatus(200);
        $response->assertSee($order->order_number);
        $response->assertSee('山田 太郎');
    }
}
