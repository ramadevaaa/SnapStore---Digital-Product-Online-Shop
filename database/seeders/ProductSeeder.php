<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = base_path('products.json');
        if (!File::exists($jsonPath)) {
            return;
        }

        $jsonContent = File::get($jsonPath);
        $products = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return;
        }

        foreach ($products as $data) {
            $product = Product::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'category' => $data['category'] ?? null,
                'image' => $data['image'] ?? null,
            ]);

            if (!empty($data['variants'])) {
                foreach ($data['variants'] as $variant) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => is_array($variant) ? $variant['name'] : $variant,
                        'price' => is_array($variant) && isset($variant['price']) ? $variant['price'] : null,
                    ]);
                }
            }

            if (!empty($data['reviews'])) {
                foreach ($data['reviews'] as $review) {
                    Review::create([
                        'product_id' => $product->id,
                        'user_name' => $review['user_name'],
                        'rating' => $review['rating'],
                        'comment' => $review['comment'],
                    ]);
                }
            }
        }
    }
}
