<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CatalogManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_product_creation_persists_its_size_and_color_stock_variants(): void
    {
        $category = Category::create([
            'name' => 'Test Apparel',
            'slug' => 'test-apparel',
            'is_active' => true,
        ]);
        $brand = Brand::create([
            'name' => 'Test Label',
            'slug' => 'test-label',
            'is_active' => true,
        ]);

        $response = $this->post(route('products.store'), [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'sku' => 'TEST-CATALOG-001',
            'name' => 'Test Wrap Dress',
            'purchase_price' => 100000,
            'selling_price' => 200000,
            'status' => 'active',
            'variants' => [
                ['size' => 'M', 'color' => 'Rose', 'stock' => 4, 'minimum_stock' => 2],
                ['size' => 'L', 'color' => 'Rose', 'stock' => 3, 'minimum_stock' => 2],
            ],
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['sku' => 'TEST-CATALOG-001', 'category_id' => $category->id]);
        $this->assertDatabaseHas('product_variants', ['size' => 'L', 'color' => 'Rose', 'stock' => 3]);
    }

    public function test_product_creation_rejects_duplicate_size_and_color_combinations(): void
    {
        $category = Category::create([
            'name' => 'Duplicate Test Apparel',
            'slug' => 'duplicate-test-apparel',
            'is_active' => true,
        ]);

        $response = $this->from(route('products.create'))->post(route('products.store'), [
            'category_id' => $category->id,
            'sku' => 'TEST-CATALOG-DUPLICATE',
            'name' => 'Duplicate Variant Dress',
            'selling_price' => 200000,
            'status' => 'active',
            'variants' => [
                ['size' => 'M', 'color' => 'Rose', 'stock' => 4, 'minimum_stock' => 2],
                ['size' => 'M', 'color' => 'Rose', 'stock' => 3, 'minimum_stock' => 2],
            ],
        ]);

        $response->assertRedirect(route('products.create'));
        $response->assertSessionHasErrors('variants.1.color');
        $this->assertDatabaseMissing('products', ['sku' => 'TEST-CATALOG-DUPLICATE']);
    }

    public function test_product_update_syncs_its_variants_and_stock(): void
    {
        $category = Category::create([
            'name' => 'Variant Update Category',
            'slug' => 'variant-update-category',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'TEST-CATALOG-UPDATE',
            'name' => 'Variant Update Dress',
            'purchase_price' => 100000,
            'selling_price' => 200000,
            'status' => 'active',
        ]);
        $existingVariant = $product->variants()->create([
            'size' => 'M',
            'color' => 'Rose',
            'stock' => 2,
            'minimum_stock' => 1,
        ]);

        $this->put(route('products.update', $product), [
            'category_id' => $category->id,
            'sku' => $product->sku,
            'name' => 'Updated Variant Dress',
            'purchase_price' => 110000,
            'selling_price' => 220000,
            'status' => 'active',
            'variants' => [
                ['id' => $existingVariant->id, 'size' => 'M', 'color' => 'Rose', 'stock' => 6, 'minimum_stock' => 2],
                ['size' => 'L', 'color' => 'Rose', 'stock' => 4, 'minimum_stock' => 2],
            ],
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated Variant Dress']);
        $this->assertDatabaseHas('product_variants', ['id' => $existingVariant->id, 'stock' => 6]);
        $this->assertDatabaseHas('product_variants', ['product_id' => $product->id, 'size' => 'L', 'stock' => 4]);
        $this->assertSame(2, $product->variants()->count());
    }

    public function test_a_category_in_use_cannot_be_deleted(): void
    {
        $category = Category::create([
            'name' => 'In Use Category',
            'slug' => 'in-use-category',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'sku' => 'TEST-CATALOG-USED',
            'name' => 'Category Retention Test',
            'purchase_price' => 0,
            'selling_price' => 50000,
            'status' => 'active',
        ]);

        $this->delete(route('categories.destroy', $category))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_category_and_brand_can_be_edited(): void
    {
        $category = Category::create([
            'name' => 'Original Category',
            'slug' => 'original-category',
            'is_active' => true,
        ]);
        $brand = Brand::create([
            'name' => 'Original Brand',
            'slug' => 'original-brand',
            'is_active' => true,
        ]);

        $this->put(route('categories.update', $category), [
            'name' => 'Updated Category',
            'description' => 'Updated description',
            'is_active' => 1,
        ])->assertRedirect(route('categories.index'));

        $this->put(route('brands.update', $brand), [
            'name' => 'Updated Brand',
            'description' => 'Updated label',
            'is_active' => 1,
        ])->assertRedirect(route('brands.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'updated-category']);
        $this->assertDatabaseHas('brands', ['id' => $brand->id, 'slug' => 'updated-brand']);
    }

    public function test_deleting_a_brand_keeps_its_products_without_a_brand(): void
    {
        $category = Category::create([
            'name' => 'Brand Delete Category',
            'slug' => 'brand-delete-category',
            'is_active' => true,
        ]);
        $brand = Brand::create([
            'name' => 'Brand To Delete',
            'slug' => 'brand-to-delete',
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'sku' => 'TEST-BRAND-DELETE',
            'name' => 'Brand Delete Product',
            'purchase_price' => 0,
            'selling_price' => 50000,
            'status' => 'active',
        ]);

        $this->delete(route('brands.destroy', $brand))
            ->assertRedirect(route('brands.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'brand_id' => null]);
        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
    }
}
