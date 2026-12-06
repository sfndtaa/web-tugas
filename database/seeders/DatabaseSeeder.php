<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\StockHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Admin WeBites Borneo',
            'email' => 'admin@webites.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Mulawarman No. 45, Samarinda, Kalimantan Timur',
        ]);

        $customerUser = User::create([
            'name' => 'Budi Pratama',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
            'phone' => '085298765432',
            'address' => 'Jl. Lambung Mangkurat No. 12, Banjarmasin, Kalimantan Selatan',
        ]);

        $customer1 = Customer::create([
            'user_id' => $customerUser->id,
            'name' => $customerUser->name,
            'phone' => $customerUser->phone,
            'email' => $customerUser->email,
            'address' => $customerUser->address,
            'total_orders' => 3,
            'total_spent' => 285000,
        ]);

        $customer2 = Customer::create([
            'user_id' => null,
            'name' => 'Siti Rahmawati',
            'phone' => '081344556677',
            'email' => 'siti.rahma@yahoo.com',
            'address' => 'Jl. Gajah Mada No. 88, Pontianak, Kalimantan Barat',
            'total_orders' => 2,
            'total_spent' => 195000,
        ]);

        $customer3 = Customer::create([
            'user_id' => null,
            'name' => 'Andi Saputra',
            'phone' => '082199887766',
            'email' => 'andi.borneo@gmail.com',
            'address' => 'Jl. Jenderal Sudirman No. 101, Balikpapan, Kalimantan Timur',
            'total_orders' => 1,
            'total_spent' => 120000,
        ]);

        // 2. Categories
        $categories = [
            [
                'name' => 'Kerupuk & Amplang',
                'slug' => 'kerupuk-dan-amplang',
                'icon' => 'fish',
                'description' => 'Aneka olahan amplang renyah khas pesisir Mahakam & Balikpapan dari ikan pipih dan belida segar pilihan.',
            ],
            [
                'name' => 'Camilan Tradisional',
                'slug' => 'camilan-tradisional',
                'icon' => 'cookie',
                'description' => 'Kudapan warisan leluhur Banjar dan Dayak yang gurih, renyah, dan sarat cita rasa nostalgia.',
            ],
            [
                'name' => 'Kue Khas Borneo',
                'slug' => 'kue-khas-borneo',
                'icon' => 'cake',
                'description' => 'Kue basah legendaris beraroma pandan suji dan telur bebek yang manis legit khas Kalimantan Selatan.',
            ],
            [
                'name' => 'Olahan Lauk & Sambal',
                'slug' => 'olahan-lauk-dan-sambal',
                'icon' => 'flame',
                'description' => 'Lauk awet praktis seperti abon ikan haruan asli serta fermentasi mandai cempedak yang menggugah selera.',
            ],
            [
                'name' => 'Kopi & Minuman Herbal',
                'slug' => 'kopi-dan-minuman-herbal',
                'icon' => 'coffee',
                'description' => 'Seduhan biji kopi Liberika eksotis Kayong Utara dan herbal alami hutan tropis Borneo.',
            ],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::create($cat);
        }

        // 3. Products
        $productsData = [
            [
                'category_slug' => 'kerupuk-dan-amplang',
                'name' => 'Amplang Ikan Pipih Belida Asli Samarinda',
                'slug' => 'amplang-ikan-pipih-belida-asli-samarinda',
                'description' => 'Amplang premium dibuat dari daging ikan belida dan pipih segar perairan Mahakam. Bertekstur sangat renyah, berongga lembut di dalam, dan beraroma ikan gurih alami tanpa amis. Cocok untuk buah tangan istimewa keluarga tercinta.',
                'origin_region' => 'Samarinda, Kalimantan Timur',
                'composition' => 'Daging ikan pipih/belida segar, tepung tapioka pilihan, telur, bawang putih, garam, minyak nabati.',
                'price' => 38000,
                'discount_price' => 35000,
                'stock' => 45,
                'min_stock' => 10,
                'image' => 'images/products/amplang.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sold_count' => 128,
            ],
            [
                'category_slug' => 'kerupuk-dan-amplang',
                'name' => 'Amplang Kuku Macan Balikpapan',
                'slug' => 'amplang-kuku-macan-balikpapan',
                'description' => 'Dinamakan kuku macan karena bentuknya yang menyerupai ujung kuku macan. Menggunakan ikan tenggiri pesisir Balikpapan berkualitas tinggi, digoreng dengan ketelitian tinggi menghasilkan kerenyahan maksimal yang meletup gurih di lidah.',
                'origin_region' => 'Balikpapan, Kalimantan Timur',
                'composition' => 'Daging ikan tenggiri segar, tepung sagu aren, rempah alami, telur ayam, garam beryodium.',
                'price' => 32000,
                'discount_price' => null,
                'stock' => 38,
                'min_stock' => 8,
                'image' => 'images/products/amplang-kuku-macan.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sold_count' => 95,
            ],
            [
                'category_slug' => 'olahan-lauk-dan-sambal',
                'name' => 'Mandai Crispy Goreng Bumbu Banjar',
                'slug' => 'mandai-crispy-goreng-bumbu-banjar',
                'description' => 'Mandai adalah kuliner legendaris berbahan dasar kulit cempedak (tiwadak) yang difermentasikan secara tradisional, lalu digoreng garing dengan baluran bumbu bawang putih dan cabai rawit gurih pedas manis. Sangat nikmat sebagai pendamping nasi hangat.',
                'origin_region' => 'Banjarmasin, Kalimantan Selatan',
                'composition' => 'Kulit buah cempedak fermentasi alami, tepung bumbu renyah, bawang merah, bawang putih, cabai, garam rempah.',
                'price' => 28000,
                'discount_price' => 25000,
                'stock' => 25,
                'min_stock' => 5,
                'image' => 'images/products/mandai-crispy.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sold_count' => 110,
            ],
            [
                'category_slug' => 'kue-khas-borneo',
                'name' => 'Bingka Barandam Pandan Asli Banjar',
                'slug' => 'bingka-barandam-pandan-asli-banjar',
                'description' => 'Kue basah tradisional bertekstur lembut mirip spons basah yang disajikan dengan kuah gula merah manis harum pandan. Terbuat dari adonan telur bebek, santan kental dan daun pandan suji asli tanpa pemanis buatan.',
                'origin_region' => 'Martapura, Kalimantan Selatan',
                'composition' => 'Telur bebek, santan kelapa murni, daun pandan & suji, gula pasir, tepung terigu khusus.',
                'price' => 45000,
                'discount_price' => 40000,
                'stock' => 15,
                'min_stock' => 5,
                'image' => 'images/products/bingka-barandam.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sold_count' => 84,
            ],
            [
                'category_slug' => 'camilan-tradisional',
                'name' => 'Kue Keminting Manis Gurih Mahakam',
                'slug' => 'kue-keminting-manis-gurih-mahakam',
                'description' => 'Kue kering klasik khas Samarinda berbentuk lonjong menyerupai kemiri (keminting). Memiliki cita rasa manis gurih yang unik dengan kerenyahan padat yang lumer perlahan saat dikunyah.',
                'origin_region' => 'Kutai Kartanegara, Kalimantan Timur',
                'composition' => 'Tepung tapioka, santan kelapa, gula aren, telur, garam, vanili alami.',
                'price' => 22000,
                'discount_price' => null,
                'stock' => 50,
                'min_stock' => 10,
                'image' => 'images/products/kue-keminting.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sold_count' => 62,
            ],
            [
                'category_slug' => 'olahan-lauk-dan-sambal',
                'name' => 'Abon Ikan Haruan (Gabus) Pedas Manis',
                'slug' => 'abon-ikan-haruan-gabus-pedas-manis',
                'description' => 'Abon kaya protein tinggi yang diolah dari ikan haruan (ikan gabus rawa) liar Kalimantan. Dimasak perlahan dengan santan dan rempah tradisional hingga berserat halus keemasan tanpa bahan pengawet sintesis.',
                'origin_region' => 'Hulu Sungai Selatan, Kalimantan Selatan',
                'composition' => 'Daging ikan haruan liar 95%, santan kelapa, ketumbar, bawang merah, cabai merah, gula aren, garam.',
                'price' => 65000,
                'discount_price' => 59000,
                'stock' => 20,
                'min_stock' => 5,
                'image' => 'images/products/abon-ikan-haruan.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sold_count' => 77,
            ],
            [
                'category_slug' => 'kerupuk-dan-amplang',
                'name' => 'Kerupuk Basah Ikan Toman Kapuas Hulu',
                'slug' => 'kerupuk-basah-ikan-toman-kapuas-hulu',
                'description' => 'Kuliner ikonik asal Kapuas Hulu mirip pempek panjang, terbuat dari daging ikan toman segar sungai Kapuas. Siap kukus atau goreng, disajikan bersama cocolan sambal kacang pedas asam segar.',
                'origin_region' => 'Kapuas Hulu, Kalimantan Barat',
                'composition' => 'Daging ikan toman sungai, sagu murni, bawang putih, lada, garam. Termasuk sambal kacang khas.',
                'price' => 48000,
                'discount_price' => null,
                'stock' => 18,
                'min_stock' => 5,
                'image' => 'images/products/kerupuk-basah.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sold_count' => 43,
            ],
            [
                'category_slug' => 'kopi-dan-minuman-herbal',
                'name' => 'Kopi Liberika Borneo Kayong Utara Gourmet Roast',
                'slug' => 'kopi-liberika-borneo-kayong-utara-gourmet-roast',
                'description' => 'Biji kopi Liberika langka dari lahan gambut tropis Kalimantan Barat. Memiliki aroma bunga nangka (jackfruit), bodi tebal, tingkat keasaman rendah yang nyaman di lambung, dengan sentuhan smokey caramel eksotis.',
                'origin_region' => 'Kayong Utara, Kalimantan Barat',
                'composition' => '100% Biji kopi Liberika Single Origin Kayong Utara (Medium-Dark Roast).',
                'price' => 55000,
                'discount_price' => 49000,
                'stock' => 30,
                'min_stock' => 6,
                'image' => 'images/products/kopi-liberika.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sold_count' => 88,
            ],
            [
                'category_slug' => 'camilan-tradisional',
                'name' => 'Dodol Asli Kandangan Manis Legit',
                'slug' => 'dodol-asli-kandangan-manis-legit',
                'description' => 'Dodol legit khas kota Kandangan Kalimantan Selatan dengan resep turun temurun. Dimasak selama 4 jam di atas kuali tembaga kayu bakar, kenyal lembut tanpa lengket berlebihan di gigi.',
                'origin_region' => 'Kandangan, Kalimantan Selatan',
                'composition' => 'Beras ketan putih, gula aren murni Amuntai, santan kelapa kental, daun pandan wangi.',
                'price' => 25000,
                'discount_price' => null,
                'stock' => 4, // low stock demonstration!
                'min_stock' => 5,
                'image' => 'images/products/dodol-kandangan.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sold_count' => 51,
            ],
            [
                'category_slug' => 'kopi-dan-minuman-herbal',
                'name' => 'Madu Hutan Tropis Liar Borneo Asli (500ml)',
                'slug' => 'madu-hutan-tropis-liar-borneo-asli-500ml',
                'description' => 'Madu murni hasil panen lestari lebah Apis Dorsata dari pohon Sialang pedalaman belantara Kalimantan. Kaya akan antioksidan, enzim alami, dan memiliki rasa manis floral hutan hujan tropis yang otentik.',
                'origin_region' => 'Kutai Barat, Kalimantan Timur',
                'composition' => '100% Raw Forest Honey (Madu Murni Tanpa Campuran / Tanpa Pasteurisasi Panas).',
                'price' => 115000,
                'discount_price' => 99000,
                'stock' => 12,
                'min_stock' => 4,
                'image' => 'images/products/madu-hutan.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sold_count' => 69,
            ],
            [
                'category_slug' => 'kopi-dan-minuman-herbal',
                'name' => 'Sirup Jeruk Sambas Segar Alami',
                'slug' => 'sirup-jeruk-sambas-segar-alami',
                'description' => 'Sari buah jeruk siam madu khas Kabupaten Sambas Kalimantan Barat yang terkenal manis menyegarkan. Sangat nikmat disajikan dingin dengan es batu di cuaca terik.',
                'origin_region' => 'Sambas, Kalimantan Barat',
                'composition' => 'Sari jeruk Sambas peras murni, gula tebu alami, air mineral, ekstrak kulit jeruk.',
                'price' => 30000,
                'discount_price' => null,
                'stock' => 22,
                'min_stock' => 5,
                'image' => 'images/products/sirup-jeruk.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sold_count' => 37,
            ],
            [
                'category_slug' => 'kopi-dan-minuman-herbal',
                'name' => 'Bawang Dayak Kering Herbal Borneo',
                'slug' => 'bawang-dayak-kering-herbal-borneo',
                'description' => 'Umbi herbal legendaris suku Dayak Kalimantan (Eleutherine palmifolia) yang dikeringkan secara higienis. Terkenal secara turun-temurun untuk menjaga kebugaran tubuh, stamina, dan daya tahan tubuh alami.',
                'origin_region' => 'Palangka Raya, Kalimantan Tengah',
                'composition' => '100% Irisan umbi bawang dayak kering pilihan.',
                'price' => 35000,
                'discount_price' => 30000,
                'stock' => 2, // low stock demonstration!
                'min_stock' => 5,
                'image' => 'images/products/bawang-dayak.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sold_count' => 45,
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $prod) {
            $catSlug = $prod['category_slug'];
            unset($prod['category_slug']);
            $prod['category_id'] = $categoryModels[$catSlug]->id;
            $product = Product::create($prod);
            $createdProducts[] = $product;

            // Log initial stock history
            StockHistory::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $product->stock + $product->sold_count,
                'previous_stock' => 0,
                'current_stock' => $product->stock + $product->sold_count,
                'reference' => 'RESTOCK-INIT',
                'notes' => 'Stok awal pembukaan toko WeBites',
                'created_at' => now()->subDays(30),
            ]);
        }

        // 4. Promotions
        $promos = [
            [
                'code' => 'BORNEO10',
                'title' => 'Diskon Sambutan Borneo 10%',
                'description' => 'Potongan 10% untuk pesanan minimal Rp 50.000 (Maksimal potongan Rp 20.000).',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_spend' => 50000,
                'max_discount' => 20000,
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->addDays(60)->toDateString(),
                'is_active' => true,
                'usage_count' => 14,
            ],
            [
                'code' => 'WEBITESHEMAT',
                'title' => 'Voucher Potongan Langsung Rp 15.000',
                'description' => 'Diskon langsung Rp 15.000 untuk transaksi belanja minimal Rp 80.000.',
                'discount_type' => 'fixed',
                'discount_value' => 15000,
                'min_spend' => 80000,
                'max_discount' => null,
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->addDays(45)->toDateString(),
                'is_active' => true,
                'usage_count' => 8,
            ],
            [
                'code' => 'OLEHOLEH5',
                'title' => 'Potongan 5% Bebas Belanja',
                'description' => 'Diskon 5% tanpa minimal belanja untuk seluruh varian camilan khas Kalimantan.',
                'discount_type' => 'percentage',
                'discount_value' => 5,
                'min_spend' => 0,
                'max_discount' => 15000,
                'start_date' => now()->subDays(2)->toDateString(),
                'end_date' => now()->addDays(30)->toDateString(),
                'is_active' => true,
                'usage_count' => 5,
            ],
        ];

        $promoModels = [];
        foreach ($promos as $promo) {
            $promoModels[$promo['code']] = Promotion::create($promo);
        }

        // 5. Orders & Sample Transactions (Past 14 Days)
        $ordersSeed = [
            [
                'order_code' => 'WB-20261105-001',
                'customer_id' => $customer1->id,
                'user_id' => $customerUser->id,
                'customer_name' => 'Budi Pratama',
                'customer_phone' => '085298765432',
                'customer_email' => 'customer@gmail.com',
                'shipping_address' => 'Jl. Lambung Mangkurat No. 12, Banjarmasin, Kalimantan Selatan',
                'shipping_method' => 'Ekspedisi Reguler (JNE/J&T)',
                'payment_method' => 'transfer_bank',
                'bank_name' => 'BCA',
                'notes' => 'Tolong dipacking kardus tebal untuk oleh-oleh ke Jawa.',
                'subtotal' => 105000,
                'discount_amount' => 10500,
                'total_amount' => 94500,
                'promotion_id' => $promoModels['BORNEO10']->id,
                'status' => 'completed',
                'payment_status' => 'paid',
                'days_ago' => 12,
                'items' => [
                    ['product_idx' => 0, 'qty' => 2, 'price' => 35000],
                    ['product_idx' => 1, 'qty' => 1, 'price' => 32000],
                ],
            ],
            [
                'order_code' => 'WB-20261108-002',
                'customer_id' => $customer2->id,
                'user_id' => null,
                'customer_name' => 'Siti Rahmawati',
                'customer_phone' => '081344556677',
                'customer_email' => 'siti.rahma@yahoo.com',
                'shipping_address' => 'Jl. Gajah Mada No. 88, Pontianak, Kalimantan Barat',
                'shipping_method' => 'Kurir Toko (Area Lokal)',
                'payment_method' => 'cod',
                'bank_name' => null,
                'notes' => 'Kirim siang hari saat jam istirahat kantor.',
                'subtotal' => 124000,
                'discount_amount' => 15000,
                'total_amount' => 109000,
                'promotion_id' => $promoModels['WEBITESHEMAT']->id,
                'status' => 'completed',
                'payment_status' => 'paid',
                'days_ago' => 9,
                'items' => [
                    ['product_idx' => 2, 'qty' => 2, 'price' => 25000],
                    ['product_idx' => 5, 'qty' => 1, 'price' => 59000],
                    ['product_idx' => 4, 'qty' => 1, 'price' => 22000],
                ],
            ],
            [
                'order_code' => 'WB-20261112-003',
                'customer_id' => $customer3->id,
                'user_id' => null,
                'customer_name' => 'Andi Saputra',
                'customer_phone' => '082199887766',
                'customer_email' => 'andi.borneo@gmail.com',
                'shipping_address' => 'Jl. Jenderal Sudirman No. 101, Balikpapan, Kalimantan Timur',
                'shipping_method' => 'Ekspedisi Reguler (JNE/J&T)',
                'payment_method' => 'transfer_bank',
                'bank_name' => 'Mandiri',
                'notes' => 'Mohon sertakan bon pembelian resmi toko.',
                'subtotal' => 134000,
                'discount_amount' => 0,
                'total_amount' => 134000,
                'promotion_id' => null,
                'status' => 'shipped',
                'payment_status' => 'paid',
                'days_ago' => 5,
                'items' => [
                    ['product_idx' => 0, 'qty' => 1, 'price' => 35000],
                    ['product_idx' => 7, 'qty' => 2, 'price' => 49000],
                ],
            ],
            [
                'order_code' => 'WB-20261115-004',
                'customer_id' => $customer1->id,
                'user_id' => $customerUser->id,
                'customer_name' => 'Budi Pratama',
                'customer_phone' => '085298765432',
                'customer_email' => 'customer@gmail.com',
                'shipping_address' => 'Jl. Lambung Mangkurat No. 12, Banjarmasin, Kalimantan Selatan',
                'shipping_method' => 'Kurir Toko (Area Lokal)',
                'payment_method' => 'transfer_bank',
                'bank_name' => 'BRI',
                'notes' => 'Pesanan kue bingka untuk acara keluarga besok.',
                'subtotal' => 115000,
                'discount_amount' => 11500,
                'total_amount' => 103500,
                'promotion_id' => $promoModels['BORNEO10']->id,
                'status' => 'processing',
                'payment_status' => 'paid',
                'days_ago' => 2,
                'items' => [
                    ['product_idx' => 3, 'qty' => 2, 'price' => 40000],
                    ['product_idx' => 0, 'qty' => 1, 'price' => 35000],
                ],
            ],
            [
                'order_code' => 'WB-20261117-005',
                'customer_id' => $customer2->id,
                'user_id' => null,
                'customer_name' => 'Siti Rahmawati',
                'customer_phone' => '081344556677',
                'customer_email' => 'siti.rahma@yahoo.com',
                'shipping_address' => 'Jl. Gajah Mada No. 88, Pontianak, Kalimantan Barat',
                'shipping_method' => 'Ambil di Toko (Pickup)',
                'payment_method' => 'transfer_bank',
                'bank_name' => 'BCA',
                'notes' => 'Nanti sore jam 17:00 saya ambil langsung ke toko.',
                'subtotal' => 99000,
                'discount_amount' => 0,
                'total_amount' => 99000,
                'promotion_id' => null,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'days_ago' => 0,
                'items' => [
                    ['product_idx' => 9, 'qty' => 1, 'price' => 99000],
                ],
            ],
        ];

        foreach ($ordersSeed as $orderData) {
            $items = $orderData['items'];
            $daysAgo = $orderData['days_ago'];
            unset($orderData['items'], $orderData['days_ago']);

            $orderDate = now()->subDays($daysAgo);
            $orderData['created_at'] = $orderDate;
            $orderData['updated_at'] = $orderDate;

            $order = Order::create($orderData);

            foreach ($items as $item) {
                $product = $createdProducts[$item['product_idx']];
                $lineSubtotal = $item['price'] * $item['qty'];

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $lineSubtotal,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);

                // Record sale stock history
                StockHistory::create([
                    'product_id' => $product->id,
                    'type' => 'sale',
                    'quantity' => $item['qty'],
                    'previous_stock' => $product->stock + $item['qty'],
                    'current_stock' => $product->stock,
                    'reference' => $order->order_code,
                    'notes' => 'Penjualan pesanan #' . $order->order_code,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }

            // Create Payment record
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $order->payment_method,
                'amount' => $order->total_amount,
                'payment_proof' => $order->payment_status === 'paid' && $order->payment_method === 'transfer_bank' ? 'payments/sample_proof.jpg' : null,
                'status' => $order->payment_status === 'paid' ? 'verified' : 'pending',
                'notes' => $order->payment_status === 'paid' ? 'Pembayaran telah diverifikasi otomatis oleh sistem' : 'Menunggu bukti transfer',
                'verified_at' => $order->payment_status === 'paid' ? $orderDate : null,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);
        }
    }
}
