<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insertOrIgnore([
            [
                'name' => 'Admin Ragil Sport',
                'email' => 'admin@ragilsport.test',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'address' => 'Jl. Selokan Mataram, Seturan, Sleman, Yogyakarta',
                'role' => 'admin',
                'level_member' => 'Gold',
                'points' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rio Anansya Putra',
                'email' => 'rio@ragilsport.test',
                'password' => Hash::make('password123'),
                'phone' => '082100000015',
                'address' => 'Condongcatur, Depok, Sleman, Yogyakarta',
                'role' => 'pelanggan',
                'level_member' => 'Silver',
                'points' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $catJersey = DB::table('categories')->insertGetId([
            'name' => 'Jersey & Tim',
            'slug' => 'jersey-tim',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catSepatu = DB::table('categories')->insertGetId([
            'name' => 'Sepatu Olahraga',
            'slug' => 'sepatu-olahraga',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catAksesori = DB::table('categories')->insertGetId([
            'name' => 'Aksesori & Perlengkapan',
            'slug' => 'aksesori-perlengkapan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $p1 = DB::table('products')->insertGetId([
            'category_id' => $catJersey,
            'name' => 'Jersey Futsal Dry-Fit Selokan Mataram',
            'slug' => 'jersey-futsal-dry-fit-selokan-mataram',
            'description' => 'Jersey latihan dan pertandingan tim dengan bahan dry-fit adem, cocok untuk mahasiswa dan komunitas.',
            'price' => 125000,
            'photo' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $p2 = DB::table('products')->insertGetId([
            'category_id' => $catSepatu,
            'name' => 'Sepatu Futsal Indoor Jogja Pro',
            'slug' => 'sepatu-futsal-indoor-jogja-pro',
            'description' => 'Outsole karet anti-slip untuk lapangan futsal vinyl dan interlock.',
            'price' => 389000,
            'photo' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $p3 = DB::table('products')->insertGetId([
            'category_id' => $catAksesori,
            'name' => 'Kaos Kaki & Decker Set Tim',
            'slug' => 'kaos-kaki-decker-set-tim',
            'description' => 'Paket pelengkap pertandingan untuk mendukung cross-selling pemesanan jersey.',
            'price' => 65000,
            'photo' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('product_sizes')->insert([
            ['product_id' => $p1, 'size' => 'M', 'stock' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $p1, 'size' => 'L', 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $p1, 'size' => 'XL', 'stock' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $p2, 'size' => '40', 'stock' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $p2, 'size' => '41', 'stock' => 9, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $p2, 'size' => '42', 'stock' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $p3, 'size' => 'All Size', 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('promos')->insert([
            'code' => 'MHSJOGJA',
            'title' => 'Promo Mahasiswa Selokan Mataram',
            'discount' => 15000,
            'valid_until' => now()->addMonths(2)->toDateString(),
            'target_level' => 'Bronze',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
