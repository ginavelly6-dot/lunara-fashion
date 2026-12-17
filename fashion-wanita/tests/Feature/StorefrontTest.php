<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_home_and_catalog_only_show_active_products(): void
    {
        $category = $this->createCategory();
        $activeProduct = $this->createProduct($category, 'PUBLIC-ACTIVE-'.uniqid(), 'Rose Everyday Blouse');
        $activeProduct->variants()->create([
            'size' => 'M',
            'color' => 'Rose',
            'stock' => 3,
            'minimum_stock' => 1,
        ]);
        $this->createProduct($category, 'PUBLIC-DRAFT-'.uniqid(), 'Private Draft Product', 'draft');

        $this->get(route('shop.home'))
            ->assertOk()
            ->assertSee('Rose Everyday Blouse')
            ->assertDontSee('Private Draft Product');

        $this->get(route('shop.index', ['category' => $category->id]))
            ->assertOk()
            ->assertSee('Rose Everyday Blouse')
            ->assertDontSee('Private Draft Product');

        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_public_product_detail_lists_available_variants_and_hides_archived_products(): void
    {
        $category = $this->createCategory();
        $product = $this->createProduct($category, 'PUBLIC-DETAIL-'.uniqid(), 'Soft Knit Top');
        $product->variants()->createMany([
            ['size' => 'S', 'color' => 'Cream', 'stock' => 2, 'minimum_stock' => 1],
            ['size' => 'M', 'color' => 'Olive', 'stock' => 0, 'minimum_stock' => 1],
        ]);
        $archived = $this->createProduct($category, 'PUBLIC-ARCHIVE-'.uniqid(), 'Archived Piece', 'archived');

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee('Soft Knit Top')
            ->assertSee('S · Cream')
            ->assertDontSee('M · Olive');

        $this->get(route('shop.show', $archived))->assertNotFound();
    }

    public function test_cart_page_explains_that_the_list_is_not_an_order(): void
    {
        $this->get(route('shop.cart'))
            ->assertOk()
            ->assertSee('Daftar ini belum menjadi pesanan')
            ->assertSee('Transaksi serta pengecekan stok akan dilakukan di kasir');
    }

    private function createCategory(): Category
    {
        return Category::create([
            'name' => 'Public Collection '.uniqid(),
            'slug' => 'public-collection-'.uniqid(),
            'is_active' => true,
        ]);
    }

    private function createProduct(Category $category, string $sku, string $name, string $status = 'active'): Product
    {
        return Product::create([
            'category_id' => $category->id,
            'sku' => $sku,
            'name' => $name,
            'selling_price' => 250000,
            'status' => $status,
        ]);
    }
}
