<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ایجاد دسته‌بندی‌های اصلی
        $categories = [
            [
                'name' => 'الکترونیک',
                'description' => 'محصولات الکترونیکی و دیجیتال',
                'sort_order' => 1,
                'subcategories' => [
                    ['name' => 'موبایل', 'description' => 'گوشی‌های هوشمند'],
                    ['name' => 'لپ‌تاپ', 'description' => 'کامپیوترهای قابل حمل'],
                    ['name' => 'تبلت', 'description' => 'تبلت‌ها و آیپدها'],
                ]
            ],
            [
                'name' => 'پوشاک',
                'description' => 'لباس و کفش',
                'sort_order' => 2,
                'subcategories' => [
                    ['name' => 'لباس مردانه', 'description' => 'پوشاک آقایان'],
                    ['name' => 'لباس زنانه', 'description' => 'پوشاک بانوان'],
                    ['name' => 'کفش', 'description' => 'انواع کفش'],
                ]
            ],
            [
                'name' => 'کتاب و لوازم التحریر',
                'description' => 'کتاب‌ها و لوازم نوشتاری',
                'sort_order' => 3,
                'subcategories' => [
                    ['name' => 'کتاب', 'description' => 'کتاب‌های مختلف'],
                    ['name' => 'لوازم التحریر', 'description' => 'قلم، دفتر و غیره'],
                ]
            ],
        ];

        foreach ($categories as $categoryData) {
            $subcategories = $categoryData['subcategories'];
            unset($categoryData['subcategories']);
            
            $categoryData['slug'] = Str::slug($categoryData['name']);
            $category = Category::create($categoryData);

            foreach ($subcategories as $subcategoryData) {
                $subcategoryData['slug'] = Str::slug($subcategoryData['name']);
                $subcategoryData['category_id'] = $category->id;
                $subcategory = Subcategory::create($subcategoryData);

                // ایجاد محصولات نمونه برای هر زیر دسته
                $this->createSampleProducts($subcategory);
            }
        }
    }

    private function createSampleProducts($subcategory)
    {
        $products = [
            [
                'name' => 'محصول نمونه 1 - ' . $subcategory->name,
                'description' => 'توضیحات محصول نمونه 1',
                'short_description' => 'توضیحات کوتاه محصول',
                'price' => 100000,
                'sale_price' => 80000,
                'sku' => 'SKU-' . $subcategory->id . '-001',
                'stock_quantity' => 50,
                'is_featured' => true,
            ],
            [
                'name' => 'محصول نمونه 2 - ' . $subcategory->name,
                'description' => 'توضیحات محصول نمونه 2',
                'short_description' => 'توضیحات کوتاه محصول',
                'price' => 150000,
                'sku' => 'SKU-' . $subcategory->id . '-002',
                'stock_quantity' => 30,
                'is_featured' => false,
            ],
            [
                'name' => 'محصول نمونه 3 - ' . $subcategory->name,
                'description' => 'توضیحات محصول نمونه 3',
                'short_description' => 'توضیحات کوتاه محصول',
                'price' => 200000,
                'sale_price' => 180000,
                'sku' => 'SKU-' . $subcategory->id . '-003',
                'stock_quantity' => 20,
                'is_featured' => true,
            ],
        ];

        foreach ($products as $productData) {
            $productData['slug'] = Str::slug($productData['name']);
            $productData['category_id'] = $subcategory->category_id;
            $productData['subcategory_id'] = $subcategory->id;
            Product::create($productData);
        }
    }
}
