<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarateHopeApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;
    /**
     * Test public banners endpoint.
     */
    public function test_public_banners_endpoint(): void
    {
        $response = $this->getJson('/api/public/banners');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         '*' => [
                             'id',
                             'image',
                             'badge',
                             'title',
                             'description',
                             'status',
                             'created_at',
                             'updated_at'
                         ]
                     ]
                 ]);
    }

    /**
     * Test public categories endpoint.
     */
    public function test_public_categories_endpoint(): void
    {
        $response = $this->getJson('/api/public/categories');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         '*' => [
                             'id',
                             'name',
                             'slug',
                             'image',
                             'description',
                             'status',
                             'created_at',
                             'updated_at'
                         ]
                     ]
                 ]);
    }

    /**
     * Test public products endpoint with pagination.
     */
    public function test_public_products_endpoint(): void
    {
        $response = $this->getJson('/api/public/products');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'current_page',
                         'data' => [
                             '*' => [
                                 'id',
                                 'name',
                                 'sku',
                                 'price',
                                 'discount_price',
                                 'stock_qty',
                                 'status',
                                 'product_images'
                             ]
                         ],
                         'first_page_url',
                         'last_page',
                         'total'
                     ]
                 ]);
    }

    /**
     * Test coupon validation.
     */
    public function test_coupon_validation_with_seeded_coupon(): void
    {
        // GOLD25 is seeded in DatabaseSeeder
        $response = $this->postJson('/api/public/coupons/validate', [
            'code' => 'GOLD25'
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => [
                         'code' => 'GOLD25',
                         'discount_type' => 'percentage',
                         'discount_value' => 25.00
                     ]
                 ]);
    }

    /**
     * Test admin login endpoint.
     */
    public function test_admin_login_works(): void
    {
        // admin@caratehope.com is seeded in DatabaseSeeder
        $response = $this->postJson('/api/admin/login', [
            'email' => 'admin@caratehope.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'token',
                         'user' => [
                             'id',
                             'name',
                             'email',
                             'role',
                             'avatar'
                         ]
                     ]
                 ]);
    }
}
