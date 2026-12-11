<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'name');

        $items = [
            ['category' => 'Elektronik', 'name' => 'Proyektor Epson', 'code' => 'ELK-001', 'stock' => 4, 'condition' => 'baik'],
            ['category' => 'Elektronik', 'name' => 'Laptop Acer', 'code' => 'ELK-002', 'stock' => 9, 'condition' => 'baik'],
            ['category' => 'Alat Kebersihan', 'name' => 'Sapu Lantai', 'code' => 'KBR-001', 'stock' => 15, 'condition' => 'baik'],
            ['category' => 'Alat Kebersihan', 'name' => 'Tempat Sampah', 'code' => 'KBR-002', 'stock' => 12, 'condition' => 'baik'],
            ['category' => 'Alat Laboratorium', 'name' => 'Mikroskop Binokuler', 'code' => 'LAB-001', 'stock' => 5, 'condition' => 'baik'],
            ['category' => 'Alat Laboratorium', 'name' => 'Tabung Reaksi', 'code' => 'LAB-002', 'stock' => 50, 'condition' => 'baik'],
            ['category' => 'Alat Laboratorium', 'name' => 'Gelas Ukur 250ml', 'code' => 'LAB-003', 'stock' => 20, 'condition' => 'rusak ringan'],
            ['category' => 'Alat Olahraga', 'name' => 'Bola Basket', 'code' => 'OLR-001', 'stock' => 6, 'condition' => 'baik'],
            ['category' => 'Alat Olahraga', 'name' => 'Raket Badminton', 'code' => 'OLR-002', 'stock' => 12, 'condition' => 'baik'],
            ['category' => 'Alat Olahraga', 'name' => 'Net Voli', 'code' => 'OLR-003', 'stock' => 4, 'condition' => 'rusak ringan'],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(
                ['code' => $item['code']],
                [
                    'category_id' => $categories[$item['category']],
                    'name' => $item['name'],
                    'stock' => $item['stock'],
                    'condition' => $item['condition'],
                ]
            );
        }
    }
}
