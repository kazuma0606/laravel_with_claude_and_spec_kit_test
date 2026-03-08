<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductBrowsingTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_product_list(): void
    {
        $product = Product::create([
            'name'        => 'テスト商品',
            'description' => 'テスト説明',
            'price'       => 1000,
            'stock'       => 5,
            'image_path'  => 'products/placeholder.jpg',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee('¥1,000');
    }

    public function test_product_detail_page_shows_product_info(): void
    {
        $product = Product::create([
            'name'        => '詳細テスト商品',
            'description' => 'これは詳細説明です。',
            'price'       => 2500,
            'stock'       => 3,
            'image_path'  => 'products/placeholder.jpg',
        ]);

        $response = $this->get("/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->description);
        $response->assertSee('¥2,500');
    }

    public function test_out_of_stock_product_shows_disabled_button(): void
    {
        $product = Product::create([
            'name'        => '在庫なし商品',
            'description' => '説明',
            'price'       => 500,
            'stock'       => 0,
            'image_path'  => 'products/placeholder.jpg',
        ]);

        $response = $this->get("/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertSee('在庫なし');
        $response->assertSee('disabled', false);
    }

    public function test_product_detail_returns_404_for_missing_product(): void
    {
        $response = $this->get('/products/9999');
        $response->assertStatus(404);
    }
}
