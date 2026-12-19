<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Save;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_administration_is_limited_to_admin_users(): void
    {
        $this->get(route('productIndex'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('productIndex'))
            ->assertForbidden();

        $admin = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)
            ->get(route('productIndex'))
            ->assertOk();

        $this->get(route('dash'))
            ->assertOk()
            ->assertSee('Store dashboard')
            ->assertSee('Recent orders');
    }

    public function test_storefront_search_matches_product_names(): void
    {
        $this->createProduct(quantity: 4, name: 'Wireless headphones');
        $this->createProduct(quantity: 3, name: 'Leather shoes');

        $this->get(route('home', ['q' => 'headphones']))
            ->assertOk()
            ->assertSee('Wireless headphones')
            ->assertDontSee('Leather shoes');
    }

    public function test_users_only_see_and_delete_their_own_cart_items(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedCart = $this->createCartItem($owner, 'Private owned item');
        $otherCart = $this->createCartItem($otherUser, 'Private other item');

        $this->actingAs($owner)
            ->get(route('cartViewProduct'))
            ->assertOk()
            ->assertSee('Private owned item')
            ->assertDontSee('Private other item');

        $this->post(route('deleteFromCart', $otherCart->id))->assertRedirect();

        $this->assertDatabaseHas('carts', ['id' => $ownedCart->id]);
        $this->assertDatabaseHas('carts', ['id' => $otherCart->id]);
    }

    public function test_saving_the_same_product_twice_creates_only_one_saved_row(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(quantity: 4);

        $this->actingAs($user)->post(route('addToSave', $product->id))->assertRedirect();
        $this->post(route('addToSave', $product->id))->assertRedirect();

        $this->assertDatabaseCount('saves', 1);
    }

    public function test_users_only_see_and_delete_their_own_saved_products(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedSave = $this->createSavedItem($owner, 'Private saved item');
        $otherSave = $this->createSavedItem($otherUser, 'Private other saved item');

        $this->actingAs($owner)
            ->get(route('viewSavedProduct'))
            ->assertOk()
            ->assertSee('Private saved item')
            ->assertDontSee('Private other saved item');

        $this->post(route('deleteFromSaved', $otherSave->id))->assertRedirect();

        $this->assertDatabaseHas('saves', ['id' => $ownedSave->id]);
        $this->assertDatabaseHas('saves', ['id' => $otherSave->id]);
    }

    public function test_cart_quantities_are_validated_and_merged_per_user(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(quantity: 5);

        $this->actingAs($user)
            ->from(route('descProduct', $product->id))
            ->post(route('addToCart', $product->id), ['quantity' => 0])
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('carts', 0);

        $this->post(route('addToCart', $product->id), ['quantity' => 2]);
        $this->post(route('addToCart', $product->id), ['quantity' => 1]);

        $this->assertDatabaseCount('carts', 1);
        $this->assertSame(3, Cart::query()->where('user_id', $user->id)->firstOrFail()->quantity);
    }

    public function test_checkout_creates_orders_and_decrements_stock_atomically(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(quantity: 4);
        $cart = $this->createCartItem($user, $product->name, $product, quantity: 2);

        $this->actingAs($user)
            ->post(route('addToOrder'))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'order_status' => 'Processing',
        ]);
        $this->assertSame(2, $product->fresh()->quantity);
        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    public function test_checkout_rejects_duplicate_cart_rows_that_exceed_combined_stock(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(quantity: 5);
        $firstCart = $this->createCartItem($user, $product->name, $product, quantity: 3);
        $secondCart = $this->createCartItem($user, $product->name, $product, quantity: 3);

        $this->actingAs($user)
            ->post(route('addToOrder'))
            ->assertRedirect();

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->quantity);
        $this->assertDatabaseHas('carts', ['id' => $firstCart->id]);
        $this->assertDatabaseHas('carts', ['id' => $secondCart->id]);
    }

    private function createSavedItem(User $user, string $name): Save
    {
        return Save::create([
            'user_id' => $user->id,
            'product_id' => '1001',
            'category' => 'Accessories',
            'name' => $name,
            'desc' => 'A saved product used by a storefront test.',
            'price' => '8.00',
            'discount_price' => null,
            'quantity' => 2,
            'img' => '',
        ]);
    }

    private function createProduct(int $quantity, string $name = 'Test product'): Product
    {
        return Product::create([
            'category' => 'Accessories',
            'name' => $name,
            'desc' => 'A product used by a storefront test.',
            'price' => '12.50',
            'discount_price' => null,
            'quantity' => $quantity,
            'img' => 'test-product.jpg',
        ]);
    }

    private function createCartItem(User $user, string $name, ?Product $product = null, int $quantity = 1): Cart
    {
        return Cart::create([
            'product_id' => $product?->id ?? 1,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'product_name' => $name,
            'img' => $product?->img ?? '',
            'price' => $product?->price ?? '5.00',
            'total_price' => ($product?->price ?? 5) * $quantity,
            'quantity' => $quantity,
        ]);
    }
}
