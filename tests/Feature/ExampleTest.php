<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_redirects_to_product_information(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/products');
    }

    public function test_product_order_link_opens_the_vapex_facebook_profile(): void
    {
        $product = Product::create([
            'brand' => 'VapeX',
            'name' => 'Test product',
            'slug' => 'test-product',
        ]);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('href="https://www.facebook.com/jasonquiritan/"', false)
            ->assertSee('Order via Facebook');
    }
}
