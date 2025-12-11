<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductCategoryPivotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::chunk(100, function ($products) {
            foreach ($products as $product) {
                if ($product->main_category_id) {
                    $product->mainCategories()->syncWithoutDetaching([$product->main_category_id]);
                }

                if ($product->category_id) {
                    $product->categories()->syncWithoutDetaching([$product->category_id]);
                }

                if ($product->sub_category_id) {
                    $product->subcategories()->syncWithoutDetaching([$product->sub_category_id]);
                }
            }
        });

        $this->command->info('✅ Existing product category data migrated to pivot tables.');
    }
}
