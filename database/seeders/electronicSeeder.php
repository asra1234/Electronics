<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\catergory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class electronicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // Create Users
       User::factory()->count(10)->create();

       // Create Categories
       $categories = [
           'Smart phones', 'Laptops', 'Smart Watches', 'Home Accessories', 'Cables'
       ];

       foreach ($categories as $category) {
           catergory::create([
               'name' => $category,
               'slug' => Str::slug($category),
               'image' => json_encode(['path' => 'categories/' . Str::slug($category) . '.jpg']),
               'is_active' => true,
           ]);
       }

       // Create Brands
       $brands = [
           'Apple', 'Samsung', 'HP', 'Asus', 'Redmi'
       ];

       foreach ($brands as $brand) {
           Brand::create([
               'name' => $brand,
               'slug' => Str::slug($brand),
               'image' => json_encode(['path' => 'brands/' . Str::slug($brand) . '.jpg']),
               'is_active' => true,
           ]);
       }

       // Create Products
       $products = [
           ['iPhone 12', 'Smart phones', 'Apple', 999.99],
           ['Galaxy S21', 'Smart phones', 'Samsung', 899.99],
           ['Apple watch', 'Smart Watch', 'Apple', 129.99],
           ['HP Laptop', 'Laptops', 'HP', 29.99]

       ];

       foreach ($products as $product) {
           Product::create([
               'name' => $product[0],
               'slug' => Str::slug($product[0]),
               'category_id' => catergory::where('name', $product[1])->first()->id,
               'brand_id' => Brand::where('name', $product[2])->first()->id,
               'price' => $product[3],
               'description' => 'This is a sample product description for ' . $product[0],
               'image' => json_encode(['path' => 'products/' . Str::slug($product[0]) . '.jpg']),
               'is_active' => true,
               'is_featured' => rand(0, 1),
               'in_stock' => rand(0, 100),
               'on_sale' => rand(0, 1),
           ]);
       }

       // Create Orders and OrderItems
       $users = User::all();
       $products = Product::all();

       foreach ($users as $user) {
           $order = Order::create([
               'user_id' => $user->id,
               'grand_total' => 0,
               'payment_method' => ['credit_card', 'paypal', 'cash'][rand(0, 2)],
               'payment_status' => ['pending', 'completed', 'failed'][rand(0, 2)],
               'currency' => 'USD',
               'shipping_amount' => rand(5, 20),
               'shipping_method' => ['standard', 'express'][rand(0, 1)],
               'notes' => 'This is a sample order note.',
           ]);

           $orderTotal = 0;
           $itemCount = rand(1, 3);

           for ($i = 0; $i < $itemCount; $i++) {
               $product = $products->random();
               $quantity = rand(1, 5);
               $unitAmount = $product->price;
               $totalAmount = $quantity * $unitAmount;

               OrderItem::create([
                   'order_id' => $order->id,
                   'product_id' => $product->id,
                   'quantity' => $quantity,
                   'unit_amount' => $unitAmount,
                   'total_amount' => $totalAmount,
               ]);

               $orderTotal += $totalAmount;
           }

           $order->update(['grand_total' => $orderTotal + $order->shipping_amount]);
       }

    }
}
