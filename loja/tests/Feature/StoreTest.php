<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    private function checkoutData(array $extra = []): array
    {
        return [
            'customer_name' => 'Maria Silva',
            'customer_email' => 'maria@example.com',
            'customer_phone' => '(11) 98888-7777',
            'customer_document' => '123.456.789-09',
            'zip' => '01001-000',
            'street' => 'Praça da Sé',
            'address_number' => '100',
            'district' => 'Sé',
            'city' => 'São Paulo',
            'state' => 'sp',
            'payment_method' => 'pix',
            ...$extra,
        ];
    }

    public function test_public_pages_render(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->for($category)->create(['is_featured' => true]);

        $this->get('/')->assertOk()->assertSee($product->name);
        $this->get('/produtos')->assertOk()->assertSee($product->name);
        $this->get('/produtos?q='.urlencode($product->name))->assertOk()->assertSee($product->name);
        $this->get(route('category', $category))->assertOk();
        $this->get(route('product', $product))->assertOk()->assertSee($product->name);
        $this->get('/carrinho')->assertOk();
        $this->get('/entrar')->assertOk();
        $this->get('/cadastro')->assertOk();
    }

    public function test_inactive_product_is_hidden(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $this->get(route('product', $product))->assertNotFound();
    }

    public function test_cart_add_update_and_remove(): void
    {
        $product = Product::factory()->create(['price' => 50, 'stock' => 3]);

        $this->post('/carrinho', ['product_id' => $product->id, 'quantity' => 2])->assertRedirect();
        $this->get('/carrinho')->assertSee($product->name)->assertSee('R$ 100,00');

        // Não passa do estoque
        $this->patch("/carrinho/{$product->id}", ['quantity' => 10]);
        $this->get('/carrinho')->assertSee('R$ 150,00');

        $this->delete("/carrinho/{$product->id}");
        $this->get('/carrinho')->assertSee('Seu carrinho está vazio');
    }

    public function test_checkout_creates_order_with_pix_discount_and_decrements_stock(): void
    {
        Notification::fake();
        $product = Product::factory()->create(['price' => 100, 'stock' => 5]);

        $this->post('/carrinho', ['product_id' => $product->id, 'quantity' => 2]);
        $response = $this->post('/checkout', $this->checkoutData());

        $order = Order::first();
        $response->assertRedirect(route('checkout.thanks', $order));

        // 200 de subtotal: frete grátis (>= 199) e 5% de desconto no PIX
        $this->assertEquals(200, $order->subtotal);
        $this->assertEquals(10, $order->discount);
        $this->assertEquals(0, $order->shipping);
        $this->assertEquals(190, $order->total);
        $this->assertSame('SP', $order->state);
        $this->assertSame('11988887777', $order->customer_phone);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertCount(1, $order->items);

        $this->get(route('checkout.thanks', $order))->assertOk()->assertSee($order->number);
        $this->get('/carrinho')->assertSee('Seu carrinho está vazio');
    }

    public function test_checkout_charges_shipping_below_threshold(): void
    {
        Notification::fake();
        $product = Product::factory()->create(['price' => 50, 'stock' => 5]);

        $this->post('/carrinho', ['product_id' => $product->id]);
        $this->post('/checkout', $this->checkoutData(['payment_method' => 'credit_card']));

        $order = Order::first();
        $this->assertEquals(19.90, $order->shipping);
        $this->assertEquals(0, $order->discount);
        $this->assertEquals(69.90, $order->total);
    }

    public function test_checkout_validates_fields(): void
    {
        $product = Product::factory()->create();
        $this->post('/carrinho', ['product_id' => $product->id]);

        $this->post('/checkout', $this->checkoutData(['customer_document' => '123', 'zip' => '']))
            ->assertSessionHasErrors(['customer_document', 'zip']);

        $this->assertSame(0, Order::count());
    }

    public function test_thank_you_page_is_private(): void
    {
        $order = Order::create([
            ...collect($this->checkoutData())->except('payment_method')->all(),
            'payment_method' => 'pix', 'subtotal' => 10, 'total' => 10,
        ]);

        $this->get(route('checkout.thanks', $order))->assertNotFound();
    }

    public function test_customer_registers_and_sees_only_own_orders(): void
    {
        $this->post('/cadastro', [
            'name' => 'João', 'email' => 'joao@example.com',
            'password' => 'senha-segura', 'password_confirmation' => 'senha-segura',
        ])->assertRedirect();
        $this->assertAuthenticated();

        $other = User::factory()->create();
        $order = Order::create([
            ...collect($this->checkoutData())->except('payment_method')->all(),
            'user_id' => $other->id, 'payment_method' => 'pix', 'subtotal' => 10, 'total' => 10,
        ]);

        $this->get('/minha-conta/pedidos')->assertOk();
        $this->get(route('account.order', $order))->assertNotFound();
    }

    public function test_wishlist_toggle(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)->post(route('account.wishlist.toggle', $product));
        $this->assertTrue($user->hasInWishlist($product));
        $this->get('/minha-conta/lista-de-desejos')->assertSee($product->name);

        $this->post(route('account.wishlist.toggle', $product));
        $this->assertFalse($user->hasInWishlist($product));
    }

    public function test_admin_area_requires_admin(): void
    {
        $this->get('/admin')->assertRedirect('/entrar');
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admin_pages_and_crud(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);

        foreach (['/admin', '/admin/produtos', '/admin/produtos/create', '/admin/categorias', '/admin/pedidos', '/admin/depoimentos', '/admin/configuracoes'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->post('/admin/produtos', ['name' => 'Garrafa Térmica', 'price' => '79.90', 'stock' => 10, 'is_active' => 1])
            ->assertRedirect();
        $this->assertDatabaseHas('products', ['slug' => 'garrafa-termica', 'is_active' => true]);

        $this->put('/admin/configuracoes', [
            'store_name' => 'Minha Loja', 'free_shipping_min' => 300, 'shipping_flat' => 25, 'pix_discount' => 10,
            'color_primary' => '#0F766E',
        ])->assertSessionHasNoErrors();
        $this->assertSame('Minha Loja', setting('store_name'));
        $this->get('/')->assertSee('Minha Loja')->assertSee('#0F766E');
    }

    public function test_canceling_order_restocks(): void
    {
        Notification::fake();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $product = Product::factory()->create(['price' => 300, 'stock' => 2]);

        $this->post('/carrinho', ['product_id' => $product->id]);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::first();
        $this->assertSame(1, $product->fresh()->stock);

        $this->actingAs($admin)->put(route('admin.orders.update', $order), ['status' => 'canceled']);
        $this->assertSame(OrderStatus::Canceled, $order->fresh()->status);
        $this->assertSame(2, $product->fresh()->stock);
    }
}
