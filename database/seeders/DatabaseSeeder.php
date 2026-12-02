<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Bibliotheque',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $member = User::factory()->create([
            'name' => 'Membre Bibliotheque',
            'email' => 'membre@example.com',
            'role' => 'member',
        ]);

        $shelves = Shelf::factory()->count(3)->create();

        Book::factory()->available()->count(6)->create([
            'user_id' => $member->id,
            'shelf_id' => fn () => $shelves->random()->id,
        ]);

        Book::factory()->count(2)->create([
            'user_id' => $admin->id,
            'shelf_id' => fn () => $shelves->random()->id,
        ]);
    }
}
