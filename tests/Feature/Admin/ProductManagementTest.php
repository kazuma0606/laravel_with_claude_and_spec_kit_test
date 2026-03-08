<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $attrs = []): Product
    {
        return Product::create(array_merge([
            'name'        => '管理テスト商品',
            'description' => '説明文',
            'price'       => 1500,
            'stock'       => 10,
            'image_path'  => 'products/test.jpg',
        ], $attrs));
    }

    private function fakeImage(): UploadedFile
    {
        return UploadedFile::fake()->create('product.jpg', 100, 'image/jpeg');
    }

    public function test_admin_product_list_returns_200(): void
    {
        $this->makeProduct();

        $response = $this->get(route('admin.products.index'));

        $response->assertStatus(200);
        $response->assertSee('管理テスト商品');
    }

    public function test_admin_create_form_returns_200(): void
    {
        $response = $this->get(route('admin.products.create'));
        $response->assertStatus(200);
    }

    public function test_admin_can_create_product(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.products.store'), [
            'name'        => '新商品',
            'description' => '説明',
            'price'       => 2000,
            'stock'       => 5,
            'image'       => $this->fakeImage(),
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $this->assertEquals(1, Product::count());
        $this->assertEquals('新商品', Product::first()->name);
    }

    public function test_admin_create_validates_required_fields(): void
    {
        $response = $this->post(route('admin.products.store'), []);

        $response->assertSessionHasErrors(['name', 'description', 'price', 'stock', 'image']);
    }

    public function test_admin_create_validates_price_is_positive(): void
    {
        Storage::fake('public');

        $response = $this->post(route('admin.products.store'), [
            'name'        => '商品',
            'description' => '説明',
            'price'       => 0,
            'stock'       => 5,
            'image'       => $this->fakeImage(),
        ]);

        $response->assertSessionHasErrors('price');
    }

    public function test_admin_edit_form_returns_200(): void
    {
        $product = $this->makeProduct();

        $response = $this->get(route('admin.products.edit', $product));
        $response->assertStatus(200);
        $response->assertSee($product->name);
    }

    public function test_admin_can_update_product(): void
    {
        Storage::fake('public');
        $product = $this->makeProduct();

        $response = $this->put(route('admin.products.update', $product), [
            'name'        => '更新後の商品名',
            'description' => '更新後の説明',
            'price'       => 3000,
            'stock'       => 20,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product->refresh();
        $this->assertEquals('更新後の商品名', $product->name);
        $this->assertEquals(3000, $product->price);
    }

    public function test_admin_can_delete_product(): void
    {
        Storage::fake('public');
        $product = $this->makeProduct();

        $response = $this->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'));
        $this->assertEquals(0, Product::count());
    }
}
