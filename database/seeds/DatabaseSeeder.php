<?php

use App\User;
use App\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@sahabatjaya.com'],
            [
                'name' => 'Admin Sahabat Jaya',
                'password' => Hash::make('password123'),
            ]
        );

        $sampleProducts = [
            [
                'name' => 'Kemeja PDH / PDL Custom Bordir',
                'category' => 'Konveksi & Bordir',
                'description' => 'Bahan American Drill / Nagata Drill berkualitas, jahitan rapi, gratis bordir logo dada & nama.',
                'price' => 135000,
            ],
            [
                'name' => 'Kaos Polo Lacoste Bordir Komputer',
                'category' => 'Kaos & Polo',
                'description' => 'Bahan Lacoste CVC adem menyerap keringat, hasil bordir komputer presisi dan padat.',
                'price' => 85000,
            ],
            [
                'name' => 'Emblem / Patch Bordir Komputer',
                'category' => 'Atribut Bordir',
                'description' => 'Menerima pembuatan patch logo sekolah, komunitas, instansi, dan TNI/Polri dengan tepi obras rapi.',
                'price' => 10000,
            ],
        ];

        foreach ($sampleProducts as $item) {
            Product::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                array_merge($item, ['slug' => Str::slug($item['name'])])
            );
        }
    }
}