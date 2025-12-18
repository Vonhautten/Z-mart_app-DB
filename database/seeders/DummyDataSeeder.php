<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        // 1. User
        $users = [
            [
                'name' => 'User1',
                'email' => 'user1@example.com',
                'password' => bcrypt('password'),
                'role' => 'user',
                'saldo' => 200000
            ],
            [
                'name' => 'User2',
                'email' => 'user2@example.com',
                'password' => bcrypt('password'),
                'role' => 'user',
                'saldo' => 150000
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['email' => $u['email']], $u);
        }

        $users = User::where('role', 'user')->get();

        // 2. Kategori
        $kategori = [
            ['name' => 'Elektronik'],
            ['name' => 'Pakaian'],
            ['name' => 'Peralatan Rumah Tangga'],
        ];

        foreach ($kategori as $kat) {
            Category::updateOrCreate($kat, $kat);
        }

        $kategori = Category::all();

        // 3. Produk
        $produk = [
            // Elektronik
            [
                'name' => 'Kipas Angin',
                'description' => 'Kipas angin hemat energi',
                'price' => 120000,
                'stock' => 10,
                'image' => null,
                'id_categories' => $kategori[0]->id_categories,
            ],
            [
                'name' => 'Televisi LED',
                'description' => 'TV LED 32 inch hemat daya',
                'price' => 1500000,
                'stock' => 5,
                'image' => null,
                'id_categories' => $kategori[0]->id_categories,
            ],
            [
                'name' => 'Powerbank',
                'description' => 'Powerbank 10000mAh',
                'price' => 180000,
                'stock' => 20,
                'image' => null,
                'id_categories' => $kategori[0]->id_categories,
            ],

            // Pakaian
            [
                'name' => 'Kaos Oblong',
                'description' => 'Kaos katun nyaman',
                'price' => 50000,
                'stock' => 25,
                'image' => null,
                'id_categories' => $kategori[1]->id_categories,
            ],
            [
                'name' => 'Jaket Hoodie',
                'description' => 'Jaket hangat dengan hoodie',
                'price' => 150000,
                'stock' => 12,
                'image' => null,
                'id_categories' => $kategori[1]->id_categories,
            ],
            [
                'name' => 'Topi Baseball',
                'description' => 'Topi gaya casual',
                'price' => 40000,
                'stock' => 30,
                'image' => null,
                'id_categories' => $kategori[1]->id_categories,
            ],

            // Peralatan Rumah Tangga
            [
                'name' => 'Set Pisau Dapur',
                'description' => 'Set pisau lengkap dengan rak',
                'price' => 75000,
                'stock' => 14,
                'image' => null,
                'id_categories' => $kategori[2]->id_categories,
            ],
            [
                'name' => 'Sapu Lantai',
                'description' => 'Sapu serat plastik kuat',
                'price' => 25000,
                'stock' => 50,
                'image' => null,
                'id_categories' => $kategori[2]->id_categories,
            ],
            [
                'name' => 'Set Panci Masak',
                'description' => 'Panci anti lengket 3 ukuran',
                'price' => 180000,
                'stock' => 6,
                'image' => null,
                'id_categories' => $kategori[2]->id_categories,
            ],
        ];

        foreach ($produk as $p) {
            Product::updateOrCreate(['name' => $p['name']], $p);
        }

        $produk = Product::all();

        // 4. Order + 5. Item
        foreach ($users as $user) {
            $order = Order::create([
                'id_users' => $user->id_users,
                'alamat_pengiriman' => 'Jl. Contoh No. ' . rand(1, 99),
                'status' => 'menunggu pembayaran',
                'total_price' => 0,
            ]);

            $total = 0;

            foreach ($produk->random(2) as $item) {
                $qty = rand(1, 3);
                $subtotal = $qty * $item->price;

                OrderItem::create([
                    'id_orders' => $order->id_orders,
                    'id_products' => $item->id_products,
                    'quantity' => $qty,
                    'price' => $item->price,
                ]);

                $total += $subtotal;
            }

            $order->update(['total_price' => $total]);
        }

        $this->command->info('Seeder dummy (user, kategori, produk, order, order item) berhasil!');
    }
}
