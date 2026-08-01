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
    // $this->call([
    //     ProductSeeder::class,
    // ]);

    User::create([
        'username' => 'admin',
        'password' => 'admin',
        'role' => 'admin'
        ]);
        
        User::create([
            'username' => 'kasir',
            'password' => 'kasir',
            'role' => 'kasir'
    ]);
}
}
