<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'password' => 'admin',
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'kasir'],
            [
                'password' => 'kasir',
                'role' => 'kasir',
            ]
        );

        $this->call([
            ProductSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
