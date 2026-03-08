<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $attrs = []): Product
    {
        return Product::create(array_merge([
            'name'        => 'テスト商品',
            'description' => '説明',
            'price'       => 1000,
            'stock'       => 10,
            'image_path'  => 'products/placeholder.jpg',
        ], $attrs));
    }

    public function test_can_add_product_to_cart(): void
    {
        $product = $this->makeProduct();

        $response = $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity'   => 2,
        ]);

        $response->assertRedirect(route('cart.index'));
        $this->assertEquals(2, session("cart.{$product->id}.qty"));
    }

    public function test_cart_page_shows_items_and_total(): void
    {
        $product = $this->makeProduct(['price' => 2000]);

        $this->withSession(['cart' => [
            $product->id => ['qty' => 3, 'price' => 2000],
        ]]);

        $response = $this->get(route('cart.index'));

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee('¥6,000');
    }

    public function test_can_update_cart_item_quantity(): void
    {
        $product = $this->makeProduct();

        $response = $this->withSession(['cart' => [
            $product->id => ['qty' => 1, 'price' => 1000],
        ]])->patch(route('cart.update', $product->id), [
            'quantity' => 3,
        ]);

        $response->assertRedirect(route('cart.index'));
        $this->assertEquals(3, session("cart.{$product->id}.qty"));
    }

    public function test_can_remove_cart_item(): void
    {
        $product = $this->makeProduct();

        $response = $this->withSession(['cart' => [
            $product->id => ['qty' => 1, 'price' => 1000],
        ]])->delete(route('cart.destroy', $product->id));

        $response->assertRedirect(route('cart.index'));
        $this->assertNull(session("cart.{$product->id}"));
    }

    public function test_cannot_add_quantity_exceeding_stock(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $response = $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity'   => 10,
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertNull(session("cart.{$product->id}"));
    }

    public function test_adding_same_product_twice_accumulates_qty(): void
    {
        $product = $this->makeProduct(['stock' => 10]);

        $this->withSession(['cart' => [
            $product->id => ['qty' => 2, 'price' => 1000],
        ]]);

        $response = $this->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity'   => 3,
        ]);

        $response->assertRedirect(route('cart.index'));
        $this->assertEquals(5, session("cart.{$product->id}.qty"));
    }
}
