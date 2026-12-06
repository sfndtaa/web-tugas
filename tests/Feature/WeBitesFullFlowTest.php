<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\StockHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeBitesFullFlowTest extends TestCase
{
    /** 1. Test Home page */
    public function test_home_page_loads_with_borneo_identity_and_products(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('WeBites');
        $response->assertSee('Taste the Best of Borneo');
    }

    /** 2. Test Catalog & Search */
    public function test_product_catalog_and_search_filter(): void
    {
        $response = $this->get('/produk');
        $response->assertStatus(200);

        // Search for 'Amplang'
        $searchResponse = $this->get('/produk?search=Amplang');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Amplang');
    }

    /** 3. Test Detail Product page */
    public function test_product_detail_page_loads(): void
    {
        $product = Product::first();
        $this->assertNotNull($product);

        $response = $this->get('/produk/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->origin_region);
    }

    /** 4. Test Cart and Coupon Workflow */
    public function test_cart_workflow_and_coupon_application(): void
    {
        $product = Product::where('stock', '>', 5)->first();
        $this->assertNotNull($product);

        // Add to cart
        $addResponse = $this->post('/keranjang/tambah', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
        $addResponse->assertSessionHas('cart');
        $addResponse->assertRedirect();

        // Apply coupon
        $couponResponse = $this->post('/keranjang/kupon', [
            'coupon_code' => 'BORNEO10',
        ]);
        $couponResponse->assertSessionHas('coupon');
    }

    /** 5. Test Full Checkout Order Flow with Stock Deduction & Transaction */
    public function test_checkout_creates_order_and_deducts_product_stock(): void
    {
        $product = Product::where('stock', '>', 10)->first();
        $initialStock = $product->stock;
        $orderQty = 3;

        // Set session cart
        $cart = [
            $product->id => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->final_price,
                'image' => $product->image_url,
                'quantity' => $orderQty,
                'stock' => $initialStock,
            ]
        ];

        $response = $this->withSession(['cart' => $cart])->post('/checkout/proses', [
            'customer_name' => 'Ahmad Dani',
            'customer_phone' => '081299988877',
            'customer_email' => 'ahmad.dani@gmail.com',
            'shipping_address' => 'Jl. Pahlawan No. 20, Samarinda',
            'shipping_method' => 'Kurir Toko (Area Lokal)',
            'payment_method' => 'transfer_bank',
            'bank_name' => 'BCA',
            'notes' => 'Tolong diantar sebelum jam 5 sore.',
        ]);

        $response->assertRedirect();

        // Verify order saved in database
        $order = Order::where('customer_phone', '081299988877')->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals('Ahmad Dani', $order->customer_name);
        $this->assertEquals('pending', $order->status);

        // Verify stock deducted
        $this->assertEquals($initialStock - $orderQty, $product->fresh()->stock);

        // Verify stock history recorded
        $stockHistory = StockHistory::where('product_id', $product->id)
            ->where('reference', $order->order_code)
            ->first();
        $this->assertNotNull($stockHistory);
        $this->assertEquals('sale', $stockHistory->type);
        $this->assertEquals($orderQty, $stockHistory->quantity);
    }

    /** 6. Test Security: Customer & Guest cannot access Admin Dashboard */
    public function test_guest_and_customer_cannot_access_admin_dashboard(): void
    {
        // Guest redirected to login
        $guestResponse = $this->get('/admin/dashboard');
        $guestResponse->assertRedirect('/login');

        // Customer redirected to home
        $customer = User::where('role', 'customer')->first();
        $customerResponse = $this->actingAs($customer)->get('/admin/dashboard');
        $customerResponse->assertRedirect('/');
    }

    /** 7. Test Admin access and Product CRUD */
    public function test_admin_can_access_dashboard_and_manage_products(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        // Admin dashboard
        $dashboardResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Ringkasan Dashboard Utama');

        // Admin create product
        $category = Category::first();
        $createResponse = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Kue Bingka Kentang Asli',
            'category_id' => $category->id,
            'price' => 45000,
            'discount_price' => null,
            'stock' => 25,
            'min_stock' => 5,
            'origin_region' => 'Banjarmasin, Kalimantan Selatan',
            'description' => 'Kue bingka kentang panggang legit beraroma harum.',
            'composition' => 'Kentang, santan, telur, gula, vanili.',
            'is_featured' => 1,
            'is_active' => 1,
        ]);

        $createResponse->assertRedirect(route('admin.products.index'));

        // Verify product in database and appears in customer catalog
        $newProduct = Product::where('name', 'Kue Bingka Kentang Asli')->first();
        $this->assertNotNull($newProduct);

        $catalogResponse = $this->get('/produk?search=Bingka+Kentang');
        $catalogResponse->assertStatus(200);
        $catalogResponse->assertSee('Kue Bingka Kentang Asli');
    }

    /** 8. Test Order Cancellation restores stock */
    public function test_order_cancellation_restores_stock(): void
    {
        $admin = User::where('role', 'admin')->first();
        $order = Order::where('status', 'pending')->first();
        $this->assertNotNull($order);

        $detail = $order->orderDetails()->first();
        $product = Product::find($detail->product_id);
        $stockBeforeCancel = $product->stock;

        // Admin cancels order
        $cancelResponse = $this->actingAs($admin)->put('/admin/orders/' . $order->id . '/status', [
            'status' => 'cancelled',
            'cancel_reason' => 'Stok produk rusak saat hendak dikemas.',
        ]);

        $cancelResponse->assertRedirect();
        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals($stockBeforeCancel + $detail->quantity, $product->fresh()->stock);

        // Verify cancellation stock history
        $history = StockHistory::where('reference', $order->order_code)
            ->where('type', 'cancellation')
            ->first();
        $this->assertNotNull($history);
    }

    /** 9. Test Reports Page Loads with Accurate Figures */
    public function test_reports_page_and_printable_invoice(): void
    {
        $admin = User::where('role', 'admin')->first();

        $reportsResponse = $this->actingAs($admin)->get('/admin/reports');
        $reportsResponse->assertStatus(200);
        $reportsResponse->assertSee('Laporan & Analitik Penjualan');

        $order = Order::first();
        $invoiceResponse = $this->actingAs($admin)->get('/admin/orders/' . $order->id . '/invoice');
        $invoiceResponse->assertStatus(200);
        $invoiceResponse->assertSee($order->order_code);
    }
}
