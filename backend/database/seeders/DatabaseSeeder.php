<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
     public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'password', 'is_admin' => true]
        );

        $categories = [
            ['name' => 'Electronics'],
            ['name' => 'Clothing'],
            ['name' => 'Home & Garden'],
            ['name' => 'Sports'],
            ['name' => 'Books'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }

        $products = [
            [
                'category_id' => 1,
                'name' => 'Bluetooth Headphones',
                'description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life.',
                'price' => 79.99,
                'stock' => 150,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Smart Watch Pro',
                'description' => 'Advanced smartwatch with health monitoring and GPS tracking.',
                'price' => 199.99,
                'stock' => 80,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'USB-C Hub Adapter',
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0, and SD card reader.',
                'price' => 34.99,
                'stock' => 200,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Classic Cotton T-Shirt',
                'description' => 'Comfortable 100% cotton t-shirt available in multiple colors.',
                'price' => 19.99,
                'stock' => 500,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Denim Jacket',
                'description' => 'Stylish denim jacket with a modern fit.',
                'price' => 59.99,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'LED Desk Lamp',
                'description' => 'Adjustable LED desk lamp with 5 brightness levels.',
                'price' => 29.99,
                'stock' => 120,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Indoor Plant Set',
                'description' => 'Set of 3 low-maintenance indoor plants with ceramic pots.',
                'price' => 44.99,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Yoga Mat Premium',
                'description' => 'Extra thick non-slip yoga mat with carrying strap.',
                'price' => 24.99,
                'stock' => 300,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Running Shoes Elite',
                'description' => 'Lightweight running shoes with superior cushioning.',
                'price' => 89.99,
                'stock' => 90,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'The Art of Programming',
                'description' => 'Comprehensive guide to modern software development practices.',
                'price' => 39.99,
                'stock' => 200,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Mindful Living',
                'description' => 'A guide to meditation and mindful practices for daily life.',
                'price' => 14.99,
                'stock' => 350,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Portable Bluetooth Speaker',
                'description' => 'Waterproof portable speaker with 12-hour battery life.',
                'price' => 49.99,
                'stock' => 0,
                'is_active' => false,
            ],
            [
                'category_id' => 1,
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest Apple smartphone with advanced camera.',
                'price' => 1199.99,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Samsung Galaxy S25',
                'description' => 'Premium Android smartphone with AI features.',
                'price' => 1099.99,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Dell XPS 15',
                'description' => 'Powerful laptop for work and development.',
                'price' => 1599.99,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'MacBook Air M4',
                'description' => 'Lightweight laptop with excellent battery life.',
                'price' => 1399.99,
                'stock' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Gaming Mouse RGB',
                'description' => 'High precision gaming mouse.',
                'price' => 49.99,
                'stock' => 100,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB mechanical keyboard with blue switches.',
                'price' => 89.99,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Wireless Headphones',
                'description' => 'Noise-cancelling Bluetooth headphones.',
                'price' => 129.99,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable speaker with rich sound.',
                'price' => 79.99,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Smart Watch',
                'description' => 'Fitness tracking and smart notifications.',
                'price' => 199.99,
                'stock' => 35,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Fitness Band',
                'description' => 'Affordable activity and sleep tracker.',
                'price' => 39.99,
                'stock' => 80,
                'is_active' => true,
            ],
            [
                'category_id' => 6,
                'name' => 'Office Chair',
                'description' => 'Ergonomic chair for comfortable working.',
                'price' => 249.99,
                'stock' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => 6,
                'name' => 'Study Desk',
                'description' => 'Modern wooden desk for home office.',
                'price' => 179.99,
                'stock' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }
    }
}
