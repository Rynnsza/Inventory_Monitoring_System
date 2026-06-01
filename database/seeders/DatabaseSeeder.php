<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockMovement;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Admin User
        $admin = User::create([
            'name' => 'Administrator RynCode',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        // 2. Create Categories
        $catElectronics = Category::create([
            'name' => 'Elektronik & Gadget',
            'slug' => 'elektronik-gadget',
            'description' => 'Peralatan elektronik, komputer, laptop, smartphone, dan aksesoris lainnya.'
        ]);

        $catFurniture = Category::create([
            'name' => 'Mebel & Furnitur',
            'slug' => 'mebel-furnitur',
            'description' => 'Meja, kursi, lemari, rak, dan berbagai perabot kayu atau logam.'
        ]);

        $catOffice = Category::create([
            'name' => 'Alat Tulis Kantor',
            'slug' => 'alat-tulis-kantor',
            'description' => 'Kertas, pena, map, binder, dan peralatan penunjang administrasi kantor.'
        ]);

        $catClothing = Category::create([
            'name' => 'Pakaian & Tekstil',
            'slug' => 'pakaian-tekstil',
            'description' => 'Seragam kerja, kaos promosi, jas lab, dan produk garmen lainnya.'
        ]);

        // 3. Create Suppliers
        $supGlobal = Supplier::create([
            'name' => 'PT. Global Elektronik Jaya',
            'email' => 'sales@globalelektronik.co.id',
            'phone' => '021-88776655',
            'address' => 'Kawasan Industri Jababeka Blok C-12, Cikarang, Bekasi'
        ]);

        $supKayu = Supplier::create([
            'name' => 'CV. Kayu Jati Abadi',
            'email' => 'info@jatiabadi.com',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Raya Jepara - Kudus KM 7, Jepara, Jawa Tengah'
        ]);

        $supOffice = Supplier::create([
            'name' => 'PT. Office Modern Utama',
            'email' => 'procurement@officemodern.com',
            'phone' => '021-44332211',
            'address' => 'Gedung Office Tower Lt. 5, Jl. Sudirman Kav. 21, Jakarta Selatan'
        ]);

        // 4. Create Products
        $p1 = Product::create([
            'category_id' => $catElectronics->id,
            'supplier_id' => $supGlobal->id,
            'sku' => 'ELE-ROG-001',
            'name' => 'Laptop ASUS ROG Strix G15',
            'description' => 'Laptop gaming dengan spesifikasi premium, Intel Core i7, 16GB RAM, 512GB SSD, RTX 4060.',
            'quantity' => 8,
            'min_quantity' => 3,
            'purchase_price' => 15000000.00,
            'selling_price' => 18500000.00,
            'image_path' => null
        ]);

        $p2 = Product::create([
            'category_id' => $catElectronics->id,
            'supplier_id' => $supGlobal->id,
            'sku' => 'ELE-LOG-002',
            'name' => 'Mouse Wireless Logitech MX Master 3S',
            'description' => 'Mouse nirkabel ergonomis profesional dengan scroll magnetik elektromagnetik dan sensor 8k DPI.',
            'quantity' => 2, // Low stock alert! (min is 5)
            'min_quantity' => 5,
            'purchase_price' => 1250000.00,
            'selling_price' => 1650000.00,
            'image_path' => null
        ]);

        $p3 = Product::create([
            'category_id' => $catFurniture->id,
            'supplier_id' => $supKayu->id,
            'sku' => 'FUR-JAT-001',
            'name' => 'Meja Kerja Kayu Jati Minimalis',
            'description' => 'Meja kerja premium terbuat dari kayu jati solid pilihan. Finishing melamin natural.',
            'quantity' => 12,
            'min_quantity' => 4,
            'purchase_price' => 1800000.00,
            'selling_price' => 2500000.00,
            'image_path' => null
        ]);

        $p4 = Product::create([
            'category_id' => $catFurniture->id,
            'supplier_id' => $supOffice->id,
            'sku' => 'FUR-ERG-002',
            'name' => 'Kursi Kantor Ergonomis OfficeMaster',
            'description' => 'Kursi kantor dengan sandaran jaring (mesh), penyangga pinggang dinamis, dan sandaran tangan 3D.',
            'quantity' => 0, // Out of stock!
            'min_quantity' => 3,
            'purchase_price' => 850000.00,
            'selling_price' => 1250000.00,
            'image_path' => null
        ]);

        $p5 = Product::create([
            'category_id' => $catOffice->id,
            'supplier_id' => $supOffice->id,
            'sku' => 'OFF-HVS-001',
            'name' => 'Kertas HVS PaperOne A4 80gr',
            'description' => 'Kertas fotokopi premium 80 gram berukuran A4. 1 Box berisi 5 Rim (2500 lembar total).',
            'quantity' => 45,
            'min_quantity' => 10,
            'purchase_price' => 42000.00,
            'selling_price' => 55000.00,
            'image_path' => null
        ]);

        // 5. Create Stock Movements (History)
        // Product 1 movements
        StockMovement::create([
            'product_id' => $p1->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'quantity' => 10,
            'reason' => 'Stok masuk awal dari pembelian supplier'
        ]);
        StockMovement::create([
            'product_id' => $p1->id,
            'user_id' => $admin->id,
            'type' => 'out',
            'quantity' => 2,
            'reason' => 'Penjualan ke pelanggan ritel'
        ]);

        // Product 2 movements
        StockMovement::create([
            'product_id' => $p2->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'quantity' => 5,
            'reason' => 'Stok masuk awal'
        ]);
        StockMovement::create([
            'product_id' => $p2->id,
            'user_id' => $admin->id,
            'type' => 'out',
            'quantity' => 3,
            'reason' => 'Barang retur ke supplier karena cacat scroll wheel'
        ]);

        // Product 3 movements
        StockMovement::create([
            'product_id' => $p3->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'quantity' => 12,
            'reason' => 'Pengadaan barang kantor baru'
        ]);

        // Product 4 movements
        StockMovement::create([
            'product_id' => $p4->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'quantity' => 5,
            'reason' => 'Stok masuk awal'
        ]);
        StockMovement::create([
            'product_id' => $p4->id,
            'user_id' => $admin->id,
            'type' => 'out',
            'quantity' => 5,
            'reason' => 'Penjualan lunas untuk PT Swasta Baru'
        ]);

        // Product 5 movements
        StockMovement::create([
            'product_id' => $p5->id,
            'user_id' => $admin->id,
            'type' => 'in',
            'quantity' => 50,
            'reason' => 'Restock bulanan alat tulis kantor'
        ]);
        StockMovement::create([
            'product_id' => $p5->id,
            'user_id' => $admin->id,
            'type' => 'out',
            'quantity' => 5,
            'reason' => 'Dipakai untuk divisi finance dan admin'
        ]);
    }
}
