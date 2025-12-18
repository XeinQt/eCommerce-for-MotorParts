<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Premium Synthetic Engine Oil 5W-30',
                'price' => 1299.00,
                'category' => 'Engine & Lubricants',
                'quantity' => 50,
                'description' => 'High-performance synthetic engine oil for optimal engine protection and fuel efficiency. Suitable for both car and motorcycle engines.',
                'status' => 'Active',
            ],
            [
                'name' => 'Ceramic Brake Pads Set',
                'price' => 2499.00,
                'category' => 'Brake System',
                'quantity' => 75,
                'description' => 'Premium ceramic brake pads with superior stopping power, low noise, and minimal dust. Fits most car models.',
                'status' => 'Active',
            ],
            [
                'name' => 'LED Headlight Bulbs H4',
                'price' => 1899.00,
                'category' => 'Lighting',
                'quantity' => 40,
                'description' => 'Ultra-bright LED headlight bulbs with 6000K white light. Easy installation, energy-efficient, and long-lasting.',
                'status' => 'Active',
            ],
            [
                'name' => 'Air Filter Replacement',
                'price' => 599.00,
                'category' => 'Filters',
                'quantity' => 35,
                'description' => 'High-quality air filter for improved engine performance and fuel economy. Compatible with various car and motorcycle models.',
                'status' => 'Active',
            ],
            [
                'name' => 'Motorcycle Chain & Sprocket Kit',
                'price' => 3299.00,
                'category' => 'Motorcycle Parts',
                'quantity' => 60,
                'description' => 'Durable chain and sprocket kit for motorcycles. Made from premium materials for long-lasting performance.',
                'status' => 'Active',
            ],
            [
                'name' => 'Car Battery 12V 60Ah',
                'price' => 4499.00,
                'category' => 'Electrical',
                'quantity' => 30,
                'description' => 'Maintenance-free car battery with high cranking power. Reliable starting power in all weather conditions.',
                'status' => 'Active',
            ],
            [
                'name' => 'Spark Plugs Set (4 pcs)',
                'price' => 899.00,
                'category' => 'Engine & Lubricants',
                'quantity' => 45,
                'description' => 'Iridium spark plugs for improved ignition and fuel efficiency. Set of 4 plugs for most 4-cylinder engines.',
                'status' => 'Active',
            ],
            [
                'name' => 'Windshield Wiper Blades Set',
                'price' => 799.00,
                'category' => 'Accessories',
                'quantity' => 55,
                'description' => 'Premium windshield wiper blades with all-weather performance. Easy installation, fits most vehicles.',
                'status' => 'Active',
            ],
            [
                'name' => 'Motorcycle Helmet Full Face',
                'price' => 3499.00,
                'category' => 'Safety Gear',
                'quantity' => 38,
                'description' => 'DOT-approved full-face motorcycle helmet with ventilation system. Multiple sizes available for comfort and safety.',
                'status' => 'Active',
            ],
            [
                'name' => 'Car Floor Mats Set (4 pcs)',
                'price' => 1299.00,
                'category' => 'Interior Accessories',
                'quantity' => 65,
                'description' => 'Heavy-duty rubber floor mats with custom fit. Protects your car interior from dirt, mud, and spills.',
                'status' => 'Active',
            ],
            [
                'name' => 'Oil Filter Premium Grade',
                'price' => 449.00,
                'category' => 'Filters',
                'quantity' => 42,
                'description' => 'High-quality oil filter with superior filtration. Extends engine life by removing contaminants from engine oil.',
                'status' => 'Active',
            ],
            [
                'name' => 'Motorcycle Exhaust System',
                'price' => 5999.00,
                'category' => 'Motorcycle Parts',
                'quantity' => 28,
                'description' => 'Performance exhaust system for motorcycles. Improves power output and gives your bike a sporty sound.',
                'status' => 'Active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
