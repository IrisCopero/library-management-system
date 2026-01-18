<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Clear tables first
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('books')->truncate();
        DB::table('members')->truncate();
        DB::table('catalogs')->truncate();
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert books
        DB::table('books')->insert([
            [
                'book_code' => 'BK001',
                'isbn' => '9783161484100',
                'title' => 'Introduction to Programming',
                'author' => 'John Doe',
                'publisher' => 'Tech Publishers',
                'publication_year' => 2023,
                'status' => 'AVAILABLE',
                'added_date' => Carbon::now()->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'book_code' => 'BK002',
                'isbn' => '9780451524935',
                'title' => 'Database Systems',
                'author' => 'Jane Smith',
                'publisher' => 'Data Press',
                'publication_year' => 2022,
                'status' => 'AVAILABLE',
                'added_date' => Carbon::now()->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'book_code' => 'BK003',
                'isbn' => '9780141439518',
                'title' => 'Web Development Basics',
                'author' => 'Robert Johnson',
                'publisher' => 'Web Press',
                'publication_year' => 2024,
                'status' => 'AVAILABLE',
                'added_date' => Carbon::now()->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        // Insert members
        DB::table('members')->insert([
            [
                'member_code' => 'MEM001',
                'name' => 'Alice Smith',
                'email' => 'alice@example.com',
                'phone' => '0987654321',
                'address' => '123 Main St, City',
                'join_date' => Carbon::now()->subMonths(6)->toDateString(),
                'status' => 'ACTIVE',
                'books_allowed' => 5,
                'current_borrowed' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'member_code' => 'MEM002',
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'phone' => '1234567890',
                'address' => '456 Oak Ave, Town',
                'join_date' => Carbon::now()->subMonths(3)->toDateString(),
                'status' => 'ACTIVE',
                'books_allowed' => 5,
                'current_borrowed' => 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        // Insert catalog
        DB::table('catalogs')->insert([
            [
                'catalog_code' => 'CAT001',
                'name' => 'Main Library Catalog',
                'description' => 'Primary catalog for all books',
                'last_updated' => Carbon::now()->toDateString(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        // Create Users
        // Librarian User
        User::create([
            'name' => 'Library Admin',
            'email' => 'librarian@library.com',
            'password' => bcrypt('password123'),
            'role' => 'librarian',
        ]);

        // Member User
        User::create([
            'name' => 'John Member',
            'email' => 'member@library.com',
            'password' => bcrypt('password123'),
            'role' => 'member',
        ]);

        echo "Seeder completed successfully!\n";
        echo "Users created:\n";
        echo "- Librarian: librarian@library.com / password123\n";
        echo "- Member: member@library.com / password123\n";
    }
}