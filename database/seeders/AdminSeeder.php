<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@vapex.local');
        $password = env('ADMIN_PASSWORD');

        if ($password) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => 'VapeX Admin',
                    'password' => Hash::make($password),
                    'is_admin' => true,
                ],
            );
        }

        Product::updateOrCreate(
            ['slug' => 'xblack-battery-v3'],
            [
                'brand' => 'XBLACK',
                'name' => 'Battery V3',
                'category' => 'Battery',
                'manufacturer' => null,
                'description' => null,
                'compliance_status' => 'Pending verification',
                'is_published' => true,
                'stock' => 0,
                'menthol_rating' => 0,
                'flavor_rating' => 0,
                'sweetness_rating' => 0,
                'sensation_rating' => 0,
                'recommendation' => null,
            ],
        );

        Product::updateOrCreate(
            ['slug' => 'zflava-v2-long-clear'],
            [
                'brand' => 'ZFLAVA',
                'name' => 'V2 Long Clear',
                'category' => 'V2 Long Clear',
                'manufacturer' => null,
                'description' => null,
                'compliance_status' => 'Pending verification',
                'is_published' => true,
                'stock' => 0,
                'menthol_rating' => 0,
                'flavor_rating' => 0,
                'sweetness_rating' => 0,
                'sensation_rating' => 0,
                'recommendation' => null,
            ],
        );
    }
}
