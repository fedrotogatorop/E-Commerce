<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            [
                'name' => 'Premium Wireless Headphones',
                'description' => 'Experience crystal-clear audio with our premium wireless headphones. Features active noise cancellation, 30-hour battery life, and ultra-comfortable ear cushions.',
                'base_price' => 199.99,
                'variants' => [
                    ['sku' => 'PWH-BLK', 'price' => 199.99, 'stock' => 50, 'attributes' => ['color' => 'Black']],
                    ['sku' => 'PWH-WHT', 'price' => 199.99, 'stock' => 35, 'attributes' => ['color' => 'White']],
                    ['sku' => 'PWH-BLU', 'price' => 209.99, 'stock' => 25, 'attributes' => ['color' => 'Navy Blue']],
                ],
            ],
            [
                'name' => 'Smart Fitness Watch Pro',
                'description' => 'Track your health and fitness goals with precision. Heart rate monitoring, GPS tracking, sleep analysis, and 7-day battery life.',
                'base_price' => 349.99,
                'variants' => [
                    ['sku' => 'SFW-42-BLK', 'price' => 349.99, 'stock' => 100, 'attributes' => ['size' => '42mm', 'color' => 'Black']],
                    ['sku' => 'SFW-44-BLK', 'price' => 379.99, 'stock' => 80, 'attributes' => ['size' => '44mm', 'color' => 'Black']],
                    ['sku' => 'SFW-42-SLV', 'price' => 349.99, 'stock' => 60, 'attributes' => ['size' => '42mm', 'color' => 'Silver']],
                ],
            ],
            [
                'name' => 'Ultra-Slim Laptop Stand',
                'description' => 'Ergonomic aluminum laptop stand that elevates your screen to eye level. Foldable design for portability, supports up to 15.6" laptops.',
                'base_price' => 49.99,
                'variants' => [
                    ['sku' => 'ULS-ALU', 'price' => 49.99, 'stock' => 200, 'attributes' => ['material' => 'Aluminum']],
                    ['sku' => 'ULS-WOD', 'price' => 39.99, 'stock' => 150, 'attributes' => ['material' => 'Bamboo']],
                ],
            ],
            [
                'name' => 'Mechanical Gaming Keyboard',
                'description' => 'RGB backlit mechanical keyboard with Cherry MX switches. Programmable macros, USB passthrough, and premium PBT keycaps.',
                'base_price' => 149.99,
                'variants' => [
                    ['sku' => 'MGK-RED', 'price' => 149.99, 'stock' => 45, 'attributes' => ['switch' => 'Red (Linear)']],
                    ['sku' => 'MGK-BLU', 'price' => 149.99, 'stock' => 40, 'attributes' => ['switch' => 'Blue (Clicky)']],
                    ['sku' => 'MGK-BRN', 'price' => 149.99, 'stock' => 55, 'attributes' => ['switch' => 'Brown (Tactile)']],
                ],
            ],
            [
                'name' => 'Portable Bluetooth Speaker',
                'description' => 'Waterproof portable speaker with 360° sound. 20-hour playtime, built-in microphone, and partyboost pairing.',
                'base_price' => 79.99,
                'variants' => [
                    ['sku' => 'PBS-BLK', 'price' => 79.99, 'stock' => 120, 'attributes' => ['color' => 'Black']],
                    ['sku' => 'PBS-RED', 'price' => 79.99, 'stock' => 80, 'attributes' => ['color' => 'Red']],
                    ['sku' => 'PBS-CAM', 'price' => 84.99, 'stock' => 60, 'attributes' => ['color' => 'Camouflage']],
                ],
            ],
            [
                'name' => 'USB-C Hub 10-in-1',
                'description' => 'Expand your laptop connectivity with HDMI 4K, SD card reader, USB 3.0 ports, Ethernet, and 100W power delivery.',
                'base_price' => 69.99,
                'variants' => [
                    ['sku' => 'UCH-10', 'price' => 69.99, 'stock' => 180, 'attributes' => ['ports' => '10-in-1']],
                ],
            ],
            [
                'name' => 'Ergonomic Office Chair',
                'description' => 'Premium mesh office chair with lumbar support, 4D armrests, adjustable headrest, and breathable mesh back.',
                'base_price' => 399.99,
                'variants' => [
                    ['sku' => 'EOC-BLK', 'price' => 399.99, 'stock' => 30, 'attributes' => ['color' => 'Black']],
                    ['sku' => 'EOC-GRY', 'price' => 399.99, 'stock' => 25, 'attributes' => ['color' => 'Grey']],
                ],
            ],
            [
                'name' => 'Wireless Charging Pad',
                'description' => 'Fast wireless charger compatible with all Qi-enabled devices. Supports 15W fast charging, slim design.',
                'base_price' => 29.99,
                'variants' => [
                    ['sku' => 'WCP-BLK', 'price' => 29.99, 'stock' => 300, 'attributes' => ['color' => 'Black']],
                    ['sku' => 'WCP-WHT', 'price' => 29.99, 'stock' => 250, 'attributes' => ['color' => 'White']],
                ],
            ],
        ];

        foreach ($products as $index => $productData) {
            $category = $categories->random();
            
            $product = Product::create([
                'category_id' => $category->id,
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'base_price' => $productData['base_price'],
                'is_active' => true,
            ]);

            foreach ($productData['variants'] as $variantData) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $variantData['sku'],
                    'price' => $variantData['price'],
                    'stock' => $variantData['stock'],
                    'attributes' => $variantData['attributes'],
                ]);
            }
        }
    }
}
