<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin LibraTech',
                'username' => 'admin',
                'email' => 'admin@libratech.test',
                'role' => 'admin',
                'phone' => '081200000001',
                'address' => 'Kantor Admin LibraTech',
            ],
            [
                'name' => 'Petugas LibraTech',
                'username' => 'petugas',
                'email' => 'petugas@libratech.test',
                'role' => 'petugas',
                'phone' => '081200000002',
                'address' => 'Ruang Layanan Perpustakaan',
            ],
            [
                'name' => 'User LibraTech',
                'username' => 'user',
                'email' => 'user@libratech.test',
                'role' => 'user',
                'phone' => '081200000003',
                'address' => 'Bogor, Jawa Barat',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                array_merge($account, [
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ])
            );
        }

        $categories = [
            [
                'name' => 'Novel',
                'description' => 'Kumpulan buku novel populer dan literatur fiksi.',
            ],
            [
                'name' => 'Pelajaran',
                'description' => 'Buku penunjang pembelajaran sekolah dan umum.',
            ],
            [
                'name' => 'Cerita Anak',
                'description' => 'Buku cerita ringan untuk anak dan keluarga.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                $category + ['slug' => Str::slug($category['name'])]
            );
        }

        $books = [
            [
                'category' => 'novel',
                'code' => 'BK-NOV-001',
                'title' => 'Yang Katanya Cemara',
                'author' => 'Vania Winola',
                'publisher' => 'LibraTech Press',
                'publication_year' => 2021,
                'isbn' => '9786020000001',
                'stock' => 8,
                'available_stock' => 8,
                'shelf_location' => 'Rak Novel A1',
            ],
            [
                'category' => 'novel',
                'code' => 'BK-NOV-002',
                'title' => 'Berani Tidak Disukai',
                'author' => 'Ichiro Kishimi & Fumitake Koga',
                'publisher' => 'Gramedia',
                'publication_year' => 2019,
                'isbn' => '9786020000002',
                'stock' => 6,
                'available_stock' => 6,
                'shelf_location' => 'Rak Novel A2',
            ],
            [
                'category' => 'pelajaran',
                'code' => 'BK-PEL-001',
                'title' => 'Bahasa Inggris',
                'author' => 'Erlangga',
                'publisher' => 'Erlangga',
                'publication_year' => 2022,
                'isbn' => '9786020000003',
                'stock' => 12,
                'available_stock' => 12,
                'shelf_location' => 'Rak Pelajaran B1',
            ],
            [
                'category' => 'pelajaran',
                'code' => 'BK-PEL-002',
                'title' => 'Pendidikan Pancasila',
                'author' => 'Erlangga',
                'publisher' => 'Erlangga',
                'publication_year' => 2023,
                'isbn' => '9786020000004',
                'stock' => 10,
                'available_stock' => 10,
                'shelf_location' => 'Rak Pelajaran B2',
            ],
            [
                'category' => 'cerita-anak',
                'code' => 'BK-CER-001',
                'title' => 'Si Kancil dan Harimau',
                'author' => 'Cerita Rakyat',
                'publisher' => 'Nusantara Kids',
                'publication_year' => 2020,
                'isbn' => '9786020000005',
                'stock' => 9,
                'available_stock' => 9,
                'shelf_location' => 'Rak Cerita C1',
            ],
            [
                'category' => 'cerita-anak',
                'code' => 'BK-CER-002',
                'title' => 'Asal Mula Danau Toba',
                'author' => 'Legenda Nusantara',
                'publisher' => 'Nusantara Kids',
                'publication_year' => 2020,
                'isbn' => '9786020000006',
                'stock' => 7,
                'available_stock' => 7,
                'shelf_location' => 'Rak Cerita C2',
            ],
        ];

        foreach ($books as $book) {
            $category = Category::where('slug', $book['category'])->first();

            Book::updateOrCreate(
                ['code' => $book['code']],
                [
                    'category_id' => $category?->id,
                    'title' => $book['title'],
                    'author' => $book['author'],
                    'publisher' => $book['publisher'],
                    'publication_year' => $book['publication_year'],
                    'isbn' => $book['isbn'],
                    'stock' => $book['stock'],
                    'available_stock' => $book['available_stock'],
                    'shelf_location' => $book['shelf_location'],
                    'synopsis' => 'Data awal koleksi buku LibraTech.',
                    'is_active' => true,
                ]
            );
        }

        User::factory(5)->create([
            'role' => 'user',
        ]);
    }
}
