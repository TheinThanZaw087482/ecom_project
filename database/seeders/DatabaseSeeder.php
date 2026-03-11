<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! User::query()->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
            ]);
        }

        $categories = Category::factory()->count(5)->create();

        $products = Product::factory()->count(30)->make()->each(function ($product) use ($categories) {
            $product->category_id = $categories->random()->id;
            $product->save();
        });

        $customers = Customer::factory()->count(20)->create();

        $paymentStatuses = ['paid', 'unpaid', 'refunded'];
        $orderStatuses = ['pending', 'processing', 'completed', 'cancelled'];

        foreach (range(1, 40) as $i) {
            $orderDate = Carbon::now()->subDays(rand(0, 330));

            $order = Order::create([
                'customer_id' => $customers->random()->id,
                'total_price' => 0,
                'payment_status' => $paymentStatuses[array_rand($paymentStatuses)],
                'order_status' => $orderStatuses[array_rand($orderStatuses)],
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            $items = $products->random(rand(1, 4));
            $total = 0;

            foreach ($items as $product) {
                $qty = rand(1, 5);
                $lineTotal = $product->price * $qty;
                $total += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $product->price,
                    'total_price' => $lineTotal,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }

            $order->update(['total_price' => $total]);
        }
    }
}
