<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'sku' => 'PA-24-001',
                'name' => 'Panci Aluminium 24cm',
                'category' => 'Masak',
                'price' => 125000,
                'cost' => 95000,
                'stock' => 15,
                'min_stock' => 10,
                'last_restock' => '2024-12-15',
            ],
            [
                'sku' => 'GK-06-002',
                'name' => 'Gelas Kaca Set 6pcs',
                'category' => 'Minum',
                'price' => 45000,
                'cost' => 28000,
                'stock' => 5,
                'min_stock' => 15,
                'last_restock' => '2024-12-10',
            ],
            [
                'sku' => 'PK-04-003',
                'name' => 'Piring Keramik Set 4pcs',
                'category' => 'Makan',
                'price' => 85000,
                'cost' => 55000,
                'stock' => 20,
                'min_stock' => 15,
                'last_restock' => '2024-12-18',
            ],
            [
                'sku' => 'WT-28-004',
                'name' => 'Wajan Teflon 28cm',
                'category' => 'Masak',
                'price' => 175000,
                'cost' => 120000,
                'stock' => 12,
                'min_stock' => 10,
                'last_restock' => '2024-12-20',
            ],
            [
                'sku' => 'SE-12-005',
                'name' => 'Sendok Set 12pcs',
                'category' => 'Makan',
                'price' => 35000,
                'cost' => 22000,
                'stock' => 30,
                'min_stock' => 20,
                'last_restock' => '2024-12-22',
            ],
            [
                'sku' => 'GA-24-006',
                'name' => 'Garpu Set 24pcs',
                'category' => 'Makan',
                'price' => 38000,
                'cost' => 25000,
                'stock' => 8,
                'min_stock' => 15,
                'last_restock' => '2024-12-05',
            ],
            [
                'sku' => 'PI-06-007',
                'name' => 'Pisau Dapur Set 6pcs',
                'category' => 'Masak',
                'price' => 95000,
                'cost' => 65000,
                'stock' => 10,
                'min_stock' => 10,
                'last_restock' => '2024-12-23',
            ],
            [
                'sku' => 'TP-50-008',
                'name' => 'Teko Plastik 5L',
                'category' => 'Minum',
                'price' => 65000,
                'cost' => 42000,
                'stock' => 22,
                'min_stock' => 15,
                'last_restock' => '2024-12-21',
            ],
            [
                'sku' => 'TK-L-009',
                'name' => 'Talenan Kayu Besar',
                'category' => 'Masak',
                'price' => 35000,
                'cost' => 20000,
                'stock' => 30,
                'min_stock' => 15,
                'last_restock' => '2024-12-15',
            ],
            [
                'sku' => 'KG-02-010',
                'name' => 'Kompor Gas 2 Tungku',
                'category' => 'Masak',
                'price' => 450000,
                'cost' => 350000,
                'stock' => 5,
                'min_stock' => 5,
                'last_restock' => '2024-12-20',
            ],
            [
                'sku' => 'TA-2L-011',
                'name' => 'Termos Air 2L',
                'category' => 'Minum',
                'price' => 65000,
                'cost' => 45000,
                'stock' => 18,
                'min_stock' => 10,
                'last_restock' => '2024-12-18',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
