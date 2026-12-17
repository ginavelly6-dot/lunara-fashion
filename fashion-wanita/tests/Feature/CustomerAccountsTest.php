<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CustomerAccountsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_customer_can_register_and_get_a_linked_customer_profile(): void
    {
        $email = 'customer-'.uniqid().'@example.test';

        $this->get(route('customer.register'))
            ->assertOk()
            ->assertSee('Buat akun Anda');

        $this->post(route('customer.register.store'), [
            'name' => 'Lunara Customer',
            'email' => $email,
            'phone' => '08123456789',
            'password' => 'customer-password-123',
            'password_confirmation' => 'customer-password-123',
        ])->assertRedirect(route('customer.account'));

        $user = User::where('email', $email)->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('customers', [
            'user_id' => $user->id,
            'email' => $email,
            'name' => 'Lunara Customer',
        ]);
        $this->get(route('customer.account'))->assertOk()->assertSee('Belum ada transaksi');
        $this->get(route('dashboard'))->assertRedirect(route('customer.account'));
    }

    public function test_customer_login_cannot_use_owner_login_or_open_owner_pages(): void
    {
        $user = User::factory()->create([
            'email' => 'customer-'.uniqid().'@example.test',
            'password' => 'customer-password-123',
            'role' => 'customer',
        ]);
        $this->createCustomerProfile($user);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'customer-password-123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('customer.login.store'), [
            'email' => $user->email,
            'password' => 'customer-password-123',
        ])->assertRedirect(route('customer.account'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('customers.index'))->assertRedirect(route('customer.account'));
    }

    public function test_customer_can_only_see_their_own_transaction_history(): void
    {
        $user = User::factory()->create([
            'email' => 'customer-'.uniqid().'@example.test',
            'role' => 'customer',
        ]);
        $customer = $this->createCustomerProfile($user);
        $otherUser = User::factory()->create([
            'email' => 'other-'.uniqid().'@example.test',
            'role' => 'customer',
        ]);
        $otherCustomer = $this->createCustomerProfile($otherUser);
        $ownSale = $this->createSale($customer, 'INV-OWN-'.uniqid());
        $otherSale = $this->createSale($otherCustomer, 'INV-OTHER-'.uniqid());

        $this->actingAs($user)
            ->get(route('customer.account'))
            ->assertOk()
            ->assertSee($ownSale->invoice_number)
            ->assertDontSee($otherSale->invoice_number);

        $this->get(route('customer.sales.show', $otherSale))->assertNotFound();
    }

    public function test_owner_can_link_a_verified_customer_account_and_merge_old_sales(): void
    {
        $legacyCustomer = Customer::create([
            'name' => 'Existing Boutique Customer',
            'email' => 'legacy-'.uniqid().'@example.test',
            'phone' => '081200000000',
        ]);
        $legacySale = $this->createSale($legacyCustomer, 'INV-LEGACY-'.uniqid());

        $user = User::factory()->create([
            'name' => 'Registered Customer',
            'email' => 'registered-'.uniqid().'@example.test',
            'role' => 'customer',
        ]);
        $accountCustomer = $this->createCustomerProfile($user);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)
            ->post(route('customers.link-account', $legacyCustomer), ['user_id' => $user->id])
            ->assertRedirect(route('customers.index'));

        $this->assertDatabaseMissing('customers', ['id' => $legacyCustomer->id]);
        $this->assertDatabaseHas('sales', [
            'id' => $legacySale->id,
            'customer_id' => $accountCustomer->id,
        ]);
        $this->actingAs($user)
            ->get(route('customer.account'))
            ->assertOk()
            ->assertSee($legacySale->invoice_number);
    }

    public function test_registration_cannot_claim_an_existing_customer_record_without_owner_verification(): void
    {
        $email = 'known-'.uniqid().'@example.test';
        Customer::create(['name' => 'Existing Customer', 'email' => $email]);

        $this->post(route('customer.register.store'), [
            'name' => 'Unverified Claim',
            'email' => $email,
            'password' => 'customer-password-123',
            'password_confirmation' => 'customer-password-123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => $email]);
    }

    private function createCustomerProfile(User $user): Customer
    {
        return Customer::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    private function createSale(Customer $customer, string $invoice): Sale
    {
        return $customer->sales()->create([
            'invoice_number' => $invoice,
            'checkout_token' => 'token-'.uniqid(),
            'customer_name' => $customer->name,
            'cashier_name' => 'Store Owner',
            'total_items' => 1,
            'subtotal' => 250000,
            'discount_amount' => 0,
            'tax_amount' => 0,
            'total_amount' => 250000,
            'payment_method' => 'cash',
            'amount_received' => 250000,
            'change_amount' => 0,
            'status' => 'completed',
            'sold_at' => now(),
        ]);
    }
}
