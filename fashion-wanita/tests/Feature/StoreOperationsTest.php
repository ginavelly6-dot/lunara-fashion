<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class StoreOperationsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_store_management_pages_render(): void
    {
        $this->get(route('pos.index'))->assertOk();
        $this->get(route('sales.index'))->assertOk();
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('employees.index'))->assertOk();
        $this->get(route('reports.index'))->assertOk();
        $this->get(route('settings.index'))->assertOk();
    }

    public function test_checkout_records_snapshots_and_reduces_stock_once(): void
    {
        $variant = $this->createVariant(stock: 3);
        $customer = Customer::create(['name' => 'Test Buyer', 'email' => 'buyer-'.uniqid().'@example.test']);
        $employee = Employee::create([
            'employee_number' => 'EMP-TEST-'.strtoupper(uniqid()),
            'name' => 'Test Cashier',
            'role' => 'Cashier',
            'is_active' => true,
        ]);
        $token = (string) Str::uuid();
        $payload = [
            'checkout_token' => $token,
            'customer_id' => $customer->id,
            'employee_id' => $employee->id,
            'items' => [['variant_id' => $variant->id, 'quantity' => 2]],
            'discount_amount' => 10000,
            'payment_method' => 'cash',
            'amount_received' => 400000,
        ];

        $this->post(route('pos.checkout'), $payload)->assertRedirect();
        $sale = Sale::where('checkout_token', $token)->firstOrFail();

        $this->assertDatabaseHas('sales', [
            'id' => $sale->id,
            'customer_name' => 'Test Buyer',
            'cashier_name' => 'Test Cashier',
            'total_items' => 2,
            'subtotal' => 400000,
            'discount_amount' => 10000,
            'total_amount' => 390000,
            'change_amount' => 10000,
        ]);
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'product_name' => 'Checkout Test Product',
            'sku' => $variant->product->sku,
            'size' => 'M',
            'color' => 'Rose',
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 1]);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $variant->id,
            'type' => 'sale_out',
            'reference' => $sale->invoice_number,
            'stock_before' => 3,
            'stock_after' => 1,
        ]);
        $this->get(route('reports.index', ['from' => today()->toDateString(), 'to' => today()->toDateString()]))
            ->assertOk()
            ->assertSee('Checkout Test Product');
        $this->get(route('reports.export', ['from' => today()->toDateString(), 'to' => today()->toDateString()]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->post(route('pos.checkout'), $payload)->assertRedirect(route('sales.show', $sale));
        $this->assertDatabaseCount('sales', 1);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 1]);
    }

    public function test_checkout_rejects_insufficient_stock_without_creating_a_sale(): void
    {
        $variant = $this->createVariant(stock: 1);

        $this->post(route('pos.checkout'), [
            'checkout_token' => (string) Str::uuid(),
            'items' => [['variant_id' => $variant->id, 'quantity' => 2]],
            'payment_method' => 'qris',
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 1]);
        $this->assertDatabaseMissing('stock_movements', ['product_variant_id' => $variant->id]);
    }

    public function test_checkout_calculates_tax_from_saved_store_settings(): void
    {
        Setting::updateOrCreate(['name' => 'tax_rate'], ['value' => '10']);
        $variant = $this->createVariant(stock: 2);

        $this->post(route('pos.checkout'), [
            'checkout_token' => (string) Str::uuid(),
            'items' => [['variant_id' => $variant->id, 'quantity' => 1]],
            'payment_method' => 'qris',
        ])->assertRedirect();

        $this->assertDatabaseHas('sales', [
            'subtotal' => 200000,
            'tax_amount' => 20000,
            'total_amount' => 220000,
            'amount_received' => 220000,
        ]);
    }

    public function test_checkout_rejects_cash_payment_below_total(): void
    {
        $variant = $this->createVariant(stock: 2);

        $this->post(route('pos.checkout'), [
            'checkout_token' => (string) Str::uuid(),
            'items' => [['variant_id' => $variant->id, 'quantity' => 1]],
            'payment_method' => 'cash',
            'amount_received' => 100000,
        ])->assertSessionHasErrors('amount_received');

        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => 2]);
    }

    public function test_settings_can_be_saved(): void
    {
        $this->put(route('settings.update'), [
            'store_name' => 'Lunara Test Store',
            'store_address' => 'Test Address',
            'store_phone' => '021-555-0000',
            'currency' => 'IDR',
            'tax_rate' => 11,
        ])->assertRedirect(route('settings.index'));

        $this->assertDatabaseHas('settings', ['name' => 'tax_rate', 'value' => '11']);
        $this->assertDatabaseHas('settings', ['name' => 'store_name', 'value' => 'Lunara Test Store']);
    }

    private function createVariant(int $stock): ProductVariant
    {
        $category = Category::create([
            'name' => 'Checkout Test Category',
            'slug' => 'checkout-test-'.uniqid(),
            'is_active' => true,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'CHECKOUT-'.strtoupper($category->id),
            'name' => 'Checkout Test Product',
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
