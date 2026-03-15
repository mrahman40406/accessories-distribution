<?php

namespace Database\Seeders;

use App\Models\Accessory;
use Illuminate\Database\Seeder;

class AccessorySeeder extends Seeder
{
    public function run()
    {
        $accessories = [
            ['name' => 'Laptop - HP', 'category' => 'Electronics', 'default_value' => 45000],
            ['name' => 'Laptop - Dell', 'category' => 'Electronics', 'default_value' => 42000],
            ['name' => 'Desktop Computer', 'category' => 'Electronics', 'default_value' => 35000],
            ['name' => 'Monitor - 20"', 'category' => 'Display', 'default_value' => 8500],
            ['name' => 'Monitor - 24"', 'category' => 'Display', 'default_value' => 12000],
            ['name' => 'Keyboard', 'category' => 'Input', 'default_value' => 850],
            ['name' => 'Mouse', 'category' => 'Input', 'default_value' => 450],
            ['name' => 'Printer - Laser', 'category' => 'Printer', 'default_value' => 15000],
            ['name' => 'Printer - Inkjet', 'category' => 'Printer', 'default_value' => 8500],
            ['name' => 'Scanner', 'category' => 'Scanner', 'default_value' => 9500],
            ['name' => 'UPS - 650VA', 'category' => 'Power', 'default_value' => 3400],
            ['name' => 'UPS - 1000VA', 'category' => 'Power', 'default_value' => 5500],
            ['name' => 'SSD - 256GB', 'category' => 'Storage', 'default_value' => 4000],
            ['name' => 'SSD - 512GB', 'category' => 'Storage', 'default_value' => 6500],
            ['name' => 'RAM - 4GB', 'category' => 'Memory', 'default_value' => 3000],
            ['name' => 'RAM - 8GB', 'category' => 'Memory', 'default_value' => 5500],
            ['name' => 'Processor - i3', 'category' => 'Processor', 'default_value' => 3500],
            ['name' => 'Processor - i5', 'category' => 'Processor', 'default_value' => 7500],
            ['name' => 'Processor - i7', 'category' => 'Processor', 'default_value' => 12500],
            ['name' => 'Motherboard', 'category' => 'Component', 'default_value' => 4700],
            ['name' => 'Internet Switch', 'category' => 'Network', 'default_value' => 800],
            ['name' => 'Router', 'category' => 'Network', 'default_value' => 2500],
            ['name' => 'Printer Head', 'category' => 'Printer', 'default_value' => 6000],
            ['name' => 'Laptop Charger', 'category' => 'Accessory', 'default_value' => 700],
            ['name' => 'USB Hub', 'category' => 'Accessory', 'default_value' => 500],
            ['name' => 'Paper Shredder', 'category' => 'Office', 'default_value' => 5500],
            ['name' => 'Laptop Bag', 'category' => 'Accessory', 'default_value' => 1200],
            ['name' => 'Speaker', 'category' => 'Audio', 'default_value' => 1400],
        ];

        foreach ($accessories as $accessory) {
            Accessory::create($accessory);
        }

        $this->command->info('Accessories seeded successfully!');
    }
}