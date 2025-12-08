<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat akun admin
        User::create([
            'name' => 'Admin Cyrus',
            'email' => 'admin@cyrus.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '08XX-XXXX-XXXX',
            'address' => 'Jakarta, Indonesia',
        ]);

        // Buat kategori default
        $categories = [
            [
                'name' => 'Buah',
                'slug' => 'buah',
                'description' => 'Bibit tanaman buah berkualitas tinggi dengan garansi kesegaran',
            ],
            [
                'name' => 'Rempah',
                'slug' => 'rempah',
                'description' => 'Bibit tanaman rempah dan herbal untuk kebutuhan dapur Anda',
            ],
            [
                'name' => 'Hias',
                'slug' => 'hias',
                'description' => 'Bibit tanaman hias yang indah untuk mempercantik rumah dan taman',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Admin dan kategori berhasil dibuat!');
    }
}
