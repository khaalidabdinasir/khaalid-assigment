<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Wireless Mouse', 'category' => 'Electronics', 'price' => 12.99, 'quantity' => 42, 'reorder_level' => 10],
            ['name' => 'Mechanical Keyboard', 'category' => 'Electronics', 'price' => 54.00, 'quantity' => 3, 'reorder_level' => 5],
            ['name' => 'Office Chair', 'category' => 'Furniture', 'price' => 129.50, 'quantity' => 8, 'reorder_level' => 5],
            ['name' => 'Standing Desk', 'category' => 'Furniture', 'price' => 249.00, 'quantity' => 2, 'reorder_level' => 3],
            ['name' => 'Notebook Set', 'category' => 'Stationery', 'price' => 6.75, 'quantity' => 120, 'reorder_level' => 20],
            ['name' => 'Ballpoint Pens (Box)', 'category' => 'Stationery', 'price' => 3.20, 'quantity' => 75, 'reorder_level' => 15],
            ['name' => 'USB-C Hub', 'category' => 'Electronics', 'price' => 24.99, 'quantity' => 15, 'reorder_level' => 8],
            ['name' => 'Desk Lamp', 'category' => 'Furniture', 'price' => 18.40, 'quantity' => 6, 'reorder_level' => 6],
            ['name' => 'Whiteboard Markers', 'category' => 'Stationery', 'price' => 4.50, 'quantity' => 30, 'reorder_level' => 10],
            ['name' => 'External Hard Drive 1TB', 'category' => 'Electronics', 'price' => 59.99, 'quantity' => 1, 'reorder_level' => 4],
        ];

        foreach ($items as $item) {
            Item::create(array_merge($item, [
                'description' => 'Sample inventory item used for demo purposes.',
                'is_active' => true,
            ]));
        }
    }
}
