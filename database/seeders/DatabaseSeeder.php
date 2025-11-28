<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Toko Buku',
            'email' => 'admin@tokobuku.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'address' => 'Jl. Admin No. 1, Jakarta',
            'phone' => '081234567890',
        ]);

        // Create Regular Users
        User::create([
            'name' => 'John Doe',
            'email' => 'user@tokobuku.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'address' => 'Jl. Merdeka No. 10, Bandung',
            'phone' => '081234567891',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@tokobuku.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'address' => 'Jl. Sudirman No. 25, Surabaya',
            'phone' => '081234567892',
        ]);

        User::create([
            'name' => 'Ahmad Hidayat',
            'email' => 'ahmad@tokobuku.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'address' => 'Jl. Gatot Subroto No. 15, Yogyakarta',
            'phone' => '081234567893',
        ]);

        // Sample Categories
        $categories = [
            ['name' => 'Fiksi', 'slug' => 'fiksi'],
            ['name' => 'Non-Fiksi', 'slug' => 'non-fiksi'],
            ['name' => 'Teknologi', 'slug' => 'teknologi'],
            ['name' => 'Bisnis', 'slug' => 'bisnis'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Sample Books
        $books = [
            [
                'category_id' => 1,
                'title' => 'Laskar Pelangi',
                'slug' => 'laskar-pelangi',
                'description' => 'Novel tentang perjuangan anak-anak di Belitung untuk mendapatkan pendidikan.',
                'price' => 85000,
                'stock' => 50,
                'image' => null,
            ],
            [
                'category_id' => 1,
                'title' => 'Bumi Manusia',
                'slug' => 'bumi-manusia',
                'description' => 'Novel sejarah karya Pramoedya Ananta Toer.',
                'price' => 95000,
                'stock' => 30,
                'image' => null,
            ],
            [
                'category_id' => 3,
                'title' => 'Belajar Laravel untuk Pemula',
                'slug' => 'belajar-laravel-untuk-pemula',
                'description' => 'Panduan lengkap belajar Laravel dari dasar hingga mahir.',
                'price' => 125000,
                'stock' => 40,
                'image' => null,
            ],
            [
                'category_id' => 4,
                'title' => 'Rich Dad Poor Dad',
                'slug' => 'rich-dad-poor-dad',
                'description' => 'Buku motivasi bisnis dan keuangan.',
                'price' => 110000,
                'stock' => 60,
                'image' => null,
            ],
            [
                'category_id' => 5,
                'title' => 'Filosofi Teras',
                'slug' => 'filosofi-teras',
                'description' => 'Pengantar filsafat Stoisisme untuk kehidupan sehari-hari.',
                'price' => 98000,
                'stock' => 45,
                'image' => null,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}

