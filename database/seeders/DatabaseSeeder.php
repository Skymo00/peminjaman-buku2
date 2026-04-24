<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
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
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@perpus.test',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('admin123'),
            ]
        );

        $student = User::updateOrCreate(
            ['username' => 'siswa1'],
            [
                'name' => 'Nadia Siswa',
                'email' => 'siswa1@perpus.test',
                'student_number' => 'NIS-001',
                'class_name' => 'XI RPL 1',
                'phone' => '081234567890',
                'address' => 'Jl. Pendidikan No. 1',
                'role' => 'siswa',
                'is_active' => true,
                'password' => Hash::make('siswa123'),
            ]
        );

        $books = collect([
            [
                'title' => 'Algoritma dan Pemrograman Dasar',
                'author' => 'Siti Rahmawati',
                'publisher' => 'Pustaka Informatika',
                'publish_year' => 2023,
                'category' => 'Teknologi',
                'shelf_code' => 'TIK-A1',
                'stock' => 5,
                'description' => 'Buku pengantar logika algoritma dan dasar pemrograman untuk siswa sekolah.',
            ],
            [
                'title' => 'Basis Data untuk Sekolah Menengah',
                'author' => 'Andi Saputra',
                'publisher' => 'Cerdas Digital',
                'publish_year' => 2022,
                'category' => 'Database',
                'shelf_code' => 'DB-B2',
                'stock' => 4,
                'description' => 'Membahas konsep ERD, relasi tabel, dan SQL dasar.',
            ],
            [
                'title' => 'Pemrograman Web Modern',
                'author' => 'Rina Oktavia',
                'publisher' => 'Media Belajar',
                'publish_year' => 2024,
                'category' => 'Web',
                'shelf_code' => 'WEB-C3',
                'stock' => 3,
                'description' => 'Panduan membangun aplikasi web dari HTML hingga backend.',
            ],
            [
                'title' => 'Matematika Diskrit Praktis',
                'author' => 'Budi Setiawan',
                'publisher' => 'Edu Press',
                'publish_year' => 2021,
                'category' => 'Matematika',
                'shelf_code' => 'MAT-D4',
                'stock' => 2,
                'description' => 'Membantu memahami logika, himpunan, dan graf secara terapan.',
            ],
        ])->map(fn (array $book) => Book::updateOrCreate(
            ['title' => $book['title']],
            $book
        ));

        Borrowing::updateOrCreate(
            ['code' => 'TRX-SEED-001'],
            [
                'user_id' => $student->id,
                'book_id' => $books->first()->id,
                'borrowed_at' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(5)->toDateString(),
                'status' => 'dipinjam',
                'notes' => 'Contoh data transaksi awal.',
            ]
        );
    }
}
