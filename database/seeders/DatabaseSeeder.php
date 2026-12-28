<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (! User::where('email', 'admin@homestay.scm')->exists()) {
            User::forceCreate([
                'name' => 'Admin',
                'email' => 'admin@homestay.scm',
                'password' => 'admin123', // khusus development
                'role' => 'admin',
            ]);
        }
    }
}
