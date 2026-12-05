<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_products_page_lists_active_products_in_a_grid(): void
    {
        Product::where('slug', 'smart-crm')->update(['is_active' => false]);

        $this->get('/products')->assertOk()
            ->assertSee('Smart ERP')
            ->assertSee('Hospital Management System')
            ->assertSee('col-xl-3', false) // 4 per row
            ->assertSee(route('products.show', 'smart-erp'), false)
            ->assertSee('assets/img/products/smart-erp.jpg', false)
            ->assertDontSee('Smart CRM');
    }

    public function test_details_page_shows_features_modules_and_more_products(): void
    {
        $this->get('/products/hospital-management-system')->assertOk()
            ->assertSee('Better patient care with less paperwork')
            ->assertSee('Electronic Patient Records')
            ->assertSee('Pharmacy')
            ->assertSee('Diagnostic centres')
            ->assertSee('More Products')
            ->assertSee(route('products.show', 'smart-erp'), false)
            ->assertDontSee('Try Live Demo'); // no demo link set
    }

    public function test_hidden_or_unknown_product_is_404(): void
    {
        Product::where('slug', 'smart-erp')->update(['is_active' => false]);

        $this->get('/products/smart-erp')->assertNotFound();
        $this->get('/products/nope')->assertNotFound();
    }

    public function test_home_shows_product_and_service_sliders(): void
    {
        $this->seed(\Database\Seeders\ServiceSeeder::class);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('marquee marquee--left', $html);   // products: right → left
        $this->assertStringContainsString('marquee marquee--right', $html);  // services: left → right
        $this->assertStringContainsString(route('products.show', 'smart-erp'), $html);
        $this->assertStringContainsString(route('service.show', 'seo-services'), $html);
        $this->assertStringContainsString('aria-hidden="true" inert', $html); // second copy for the loop is hidden from screen readers
    }

    public function test_products_are_in_the_menu(): void
    {
        $this->get('/')->assertSee('<li><a href="'.route('products').'">Products </a></li>', false);
    }

    public function test_admin_can_add_edit_and_delete_a_product(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/admin/products')->assertOk()->assertSee('Smart ERP');
        $this->get('/admin/products/create')->assertOk();

        $this->post('/admin/products', [
            'name' => 'Pharmacy Software',
            'category' => 'Healthcare',
            'summary' => 'Sell medicine fast.',
            'tagline' => 'For every pharmacy',
            'overview' => "First paragraph.\n\nSecond paragraph.",
            'features' => [['title' => 'Expiry alerts', 'text' => 'Never sell expired stock.'], ['title' => '', 'text' => '']],
            'modules' => "Sales\n\nPurchase\n",
            'ideal_for' => 'Pharmacies',
            'demo_url' => 'demo.example.com',
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('p.jpg', 800, 600),
        ])->assertRedirect('/admin/products');

        $product = Product::where('slug', 'pharmacy-software')->firstOrFail();
        $this->assertSame([['title' => 'Expiry alerts', 'text' => 'Never sell expired stock.']], $product->features);
        $this->assertSame(['Sales', 'Purchase'], $product->modules);
        Storage::disk('public')->assertExists($product->image);

        $this->get('/products/pharmacy-software')->assertOk()
            ->assertSee('<p>Second paragraph.</p>', false)
            ->assertSee('href="https://demo.example.com"', false);

        $this->put("/admin/products/{$product->id}", ['name' => 'Pharmacy Pro', 'slug' => 'pharmacy-pro'])->assertRedirect('/admin/products');
        $this->assertFalse($product->fresh()->is_active);

        $image = $product->fresh()->image;
        $this->delete("/admin/products/{$product->id}")->assertRedirect('/admin/products');
        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_non_admin_cannot_manage_products(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/products')->assertForbidden();
    }
}
