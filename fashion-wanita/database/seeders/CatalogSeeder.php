<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];

        foreach ([
            'Dress' => 'Dress dan gaun untuk berbagai kesempatan.',
            'Tops' => 'Blouse, kemeja, dan atasan harian.',
            'Bottoms' => 'Celana dan rok untuk koleksi butik.',
            'Outerwear' => 'Cardigan, jaket, dan luaran.',
            'Hijab' => 'Hijab dan aksesori pelengkap.',
            'Knitwear' => 'Sweater dan koleksi rajut.',
        ] as $name => $description) {
            $categories[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description, 'is_active' => true],
            );
        }

        $brands = [];

        foreach (['Lunara Basics', 'Atelier Sora', 'Naya Studio', 'Rona Collection'] as $name) {
            $brands[$name] = Brand::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => 'Label pilihan Lunara Studio.', 'is_active' => true],
            );
        }

        $products = [
            [
                'sku' => 'LNR-DR-001', 'name' => 'Aurelia Wrap Dress', 'category' => 'Dress', 'brand' => 'Atelier Sora',
                'purchase_price' => 185000, 'selling_price' => 329000, 'color' => 'Dusty Rose', 'image_path' => 'products/aurelia-dress.jpg',
                'variants' => [['size' => 'S', 'stock' => 4], ['size' => 'M', 'stock' => 8], ['size' => 'L', 'stock' => 3]],
            ],
            [
                'sku' => 'LNR-TP-002', 'name' => 'Mira Linen Blouse', 'category' => 'Tops', 'brand' => 'Lunara Basics',
                'purchase_price' => 95000, 'selling_price' => 189000, 'color' => 'Ivory', 'image_path' => 'products/mira-blouse.jpg',
                'variants' => [['size' => 'S', 'stock' => 8], ['size' => 'M', 'stock' => 12], ['size' => 'L', 'stock' => 6]],
            ],
            [
                'sku' => 'LNR-BT-003', 'name' => 'Sena Wide-leg Trousers', 'category' => 'Bottoms', 'brand' => 'Naya Studio',
                'purchase_price' => 145000, 'selling_price' => 269000, 'color' => 'Mocha', 'image_path' => 'products/sena-trousers.jpg',
                'variants' => [['size' => 'S', 'stock' => 2], ['size' => 'M', 'stock' => 5], ['size' => 'L', 'stock' => 4]],
            ],
            [
                'sku' => 'LNR-OW-004', 'name' => 'Elara Soft Cardigan', 'category' => 'Outerwear', 'brand' => 'Atelier Sora',
                'purchase_price' => 160000, 'selling_price' => 299000, 'color' => 'Sage', 'image_path' => 'products/elara-cardigan.jpg',
                'variants' => [['size' => 'All Size', 'stock' => 7]],
            ],
            [
                'sku' => 'LNR-HJ-005', 'name' => 'Cloud Voal Scarf', 'category' => 'Hijab', 'brand' => 'Rona Collection',
                'purchase_price' => 42000, 'selling_price' => 89000, 'color' => 'Sand', 'image_path' => 'products/cloud-scarf.jpg',
                'variants' => [['size' => 'All Size', 'stock' => 14]],
            ],
            [
                'sku' => 'LNR-DR-006', 'name' => 'Nadine Pleated Midi', 'category' => 'Dress', 'brand' => 'Naya Studio',
                'purchase_price' => 210000, 'selling_price' => 379000, 'color' => 'Midnight', 'image_path' => 'products/nadine-dress.jpg',
                'variants' => [['size' => 'S', 'stock' => 3], ['size' => 'M', 'stock' => 5], ['size' => 'L', 'stock' => 2]],
            ],
            [
                'sku' => 'LNR-KN-007', 'name' => 'Celine Ribbed Knit Top', 'category' => 'Knitwear', 'brand' => 'Lunara Basics',
                'purchase_price' => 88000, 'selling_price' => 175000, 'color' => 'Oat', 'image_path' => 'products/celine-knit.jpg',
                'variants' => [['size' => 'S', 'stock' => 5], ['size' => 'M', 'stock' => 9], ['size' => 'L', 'stock' => 4]],
            ],
            [
                'sku' => 'LNR-BT-008', 'name' => 'Aruna Pleated Skirt', 'category' => 'Bottoms', 'brand' => 'Rona Collection',
                'purchase_price' => 120000, 'selling_price' => 235000, 'color' => 'Blush', 'image_path' => 'products/aruna-skirt.jpg',
                'variants' => [['size' => 'S', 'stock' => 6], ['size' => 'M', 'stock' => 7], ['size' => 'L', 'stock' => 3]],
            ],
        ];

        foreach ($products as $data) {
            $product = Product::firstOrCreate(
                ['sku' => $data['sku']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'brand_id' => $brands[$data['brand']]->id,
                    'name' => $data['name'],
                    'description' => 'Koleksi pilihan Lunara Studio dengan bahan nyaman untuk dipakai sepanjang hari.',
                    'purchase_price' => $data['purchase_price'],
                    'selling_price' => $data['selling_price'],
                    'image_path' => $data['image_path'],
                    'status' => 'active',
                ],
            );

            if (! $product->image_path || in_array($product->image_path, [
                'products/aurelia-dress.jpg',
                'products/mira-blouse.jpg',
                'products/sena-trousers.jpg',
            ], true)) {
                $product->update(['image_path' => $data['image_path']]);
            }

            foreach ($data['variants'] as $variant) {
                $product->variants()->firstOrCreate(
                    ['size' => $variant['size'], 'color' => $data['color']],
                    ['stock' => $variant['stock'], 'minimum_stock' => 3],
                );
            }
        }
    }
}
