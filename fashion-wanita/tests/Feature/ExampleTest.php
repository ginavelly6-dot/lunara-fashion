<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_starts_at_login_and_keeps_the_public_storefront_available(): void
    {
        $this->get('/')->assertRedirect(route('login'));

        $this->get(route('login'))->assertOk()->assertSee('Masuk ke LUNARA');
        $this->get(route('shop.home'))->assertOk()->assertSee('Elegan dalam');
    }
}
