<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@7strading.com'],
            [
                'name' => '7s Trading Admin',
                'password' => Hash::make('Admin@12345'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@7strading.com'],
            [
                'name' => 'Operations Manager',
                'password' => Hash::make('Manager@12345'),
                'is_admin' => false,
            ]
        );

        $categories = collect([
            ['name' => 'Frozen Items', 'slug' => 'frozen-items'],
            ['name' => 'Half Cooked', 'slug' => 'half-cooked'],
            ['name' => 'Chammanthi', 'slug' => 'chammanthi'],
        ])->map(fn (array $category) => Category::updateOrCreate(['slug' => $category['slug']], $category));

        $brands = collect([
            ['name' => 'Thekkans', 'slug' => 'thekkans'],
            ['name' => 'Brahmins', 'slug' => 'brahmins'],
            ['name' => 'Marias', 'slug' => 'marias'],
            ['name' => 'Vishnu Bhavan', 'slug' => 'vishnubhavan'],
        ])->map(fn (array $brand) => Brand::updateOrCreate(['slug' => $brand['slug']], $brand));

        $products = [
            ['name' => 'Drumstick', 'brand' => 'Vishnu Bhavan', 'pack_size' => '500g', 'price' => 11.88, 'category' => 'frozen-items', 'image' => 'assets/images/brands/vishnubhavan-1.png'],
            ['name' => 'Catering Porotta', 'brand' => 'Thekkans', 'pack_size' => '500g', 'price' => 11.88, 'category' => 'half-cooked', 'image' => 'assets/images/brands/thekkans-1.png'],
            ['name' => 'Ulli Chammanthi', 'brand' => 'Marias', 'pack_size' => '500g', 'price' => 11.88, 'category' => 'chammanthi', 'image' => 'assets/images/brands/marias-1.png'],
        ];

        $createdProducts = collect($products)->map(function (array $product) use ($categories, $brands) {
            $category = $categories->firstWhere('slug', $product['category']);

            return Product::updateOrCreate(
                ['slug' => Str::slug($product['name'])],
                [
                    'category_id' => $category?->id,
                    'brand_id' => $brands->firstWhere('name', $product['brand'])?->id,
                    'name' => $product['name'],
                    'slug' => Str::slug($product['name']),
                    'brand' => $product['brand'],
                    'pack_size' => $product['pack_size'],
                    'price' => $product['price'],
                    'stock_quantity' => 100,
                    'image' => $product['image'],
                    'description' => $product['name'].' premium wholesale item.',
                    'is_active' => true,
                ]
            );
        });

        $order = Order::updateOrCreate(
            ['order_number' => 'WHQ-1001'],
            [
                'user_id' => $admin->id,
                'customer_name' => 'Sample Buyer',
                'customer_email' => 'buyer@example.com',
                'customer_phone' => '+44 7000 000000',
                'status' => 'pending',
                'total_amount' => 178.20,
            ]
        );

        $order->items()->delete();

        foreach ($createdProducts as $product) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'pack_size' => $product->pack_size,
                'quantity' => 5,
                'unit_price' => $product->price,
                'line_total' => (float) $product->price * 5,
            ]);
        }

        $order->update([
            'total_amount' => $order->items()->sum('line_total'),
        ]);
    }
}
