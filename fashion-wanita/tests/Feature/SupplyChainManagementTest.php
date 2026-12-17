<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SupplyChainManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_supply_chain_pages_render(): void
    {
        $this->get(route('inventory.index'))->assertOk();
        $this->get(route('suppliers.index'))->assertOk();
        $this->get(route('purchase-orders.index'))->assertOk();
        $this->get(route('purchase-orders.create'))->assertOk();
    }

    public function test_inventory_adjustment_rejects_stock_out_above_available_quantity(): void
    {
        $variant = $this->createVariant(stock: 3);

        $this->post(route('inventory.adjust', $variant), [
            'type' => 'out',
            'quantity' => 4,
            'note' => 'Damaged items',
        ])->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 3]);
        $this->assertDatabaseMissing('stock_movements', ['product_variant_id' => $variant->id]);
    }

    public function test_inventory_adjustment_updates_stock_and_records_a_movement(): void
    {
        $variant = $this->createVariant(stock: 3);

        $this->post(route('inventory.adjust', $variant), [
            'type' => 'in',
            'quantity' => 5,
            'note' => 'Stock count',
        ])->assertRedirect(route('inventory.index'));

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 8]);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $variant->id,
            'type' => 'manual_in',
            'quantity' => 5,
            'stock_before' => 3,
            'stock_after' => 8,
        ]);
    }

    public function test_purchase_order_receipt_updates_stock_once_only(): void
    {
        $supplier = Supplier::create(['name' => 'Test Supplier', 'is_active' => true]);
        $variant = $this->createVariant(stock: 2);

        $this->post(route('purchase-orders.store'), [
            'supplier_id' => $supplier->id,
            'order_date' => now()->toDateString(),
            'items' => [[
                'variant_id' => $variant->id,
                'quantity' => 4,
                'unit_cost' => 125000,
            ]],
        ])->assertRedirect(route('purchase-orders.index'));

        $order = PurchaseOrder::firstOrFail();
        $this->post(route('purchase-orders.approve', $order))->assertRedirect();
        $this->post(route('purchase-orders.receive', $order))->assertRedirect();

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 6]);
        $this->assertDatabaseHas('purchase_orders', ['id' => $order->id, 'status' => 'received']);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $variant->id,
            'type' => 'purchase_in',
            'quantity' => 4,
            'reference' => $order->po_number,
        ]);

        $this->post(route('purchase-orders.receive', $order))->assertSessionHasErrors('purchase_order');
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 6]);
        $this->assertDatabaseCount('stock_movements', 1);
    }

    public function test_purchase_order_cannot_use_an_inactive_supplier(): void
    {
        $supplier = Supplier::create(['name' => 'Inactive Supplier', 'is_active' => false]);
        $variant = $this->createVariant(stock: 2);

        $this->from(route('purchase-orders.create'))->post(route('purchase-orders.store'), [
            'supplier_id' => $supplier->id,
            'order_date' => now()->toDateString(),
            'items' => [[
                'variant_id' => $variant->id,
                'quantity' => 1,
                'unit_cost' => 100000,
            ]],
        ])->assertRedirect(route('purchase-orders.create'))
            ->assertSessionHasErrors('supplier_id');

        $this->assertDatabaseCount('purchase_orders', 0);
    }

    private function createVariant(int $stock): ProductVariant
    {
        $category = Category::create([
            'name' => 'Supply Test Category',
            'slug' => 'supply-test-'.uniqid(),
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'SUPPLY-'.strtoupper(uniqid()),
            'name' => 'Supply Test Product',
            'purchase_price' => 100000,
            'selling_price' => 200000,
            'status' => 'active',
        ]);

        return $product->variants()->create([
            'size' => 'M',
            'color' => 'Rose',
            'stock' => $stock,
            'minimum_stock' => 1,
        ]);
    }
}
