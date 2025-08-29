<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
{
    User::create([
        'name' => 'Default User',
        'email' => 'admin@example.com',
        'password' => Hash::make('password123'),
    ]);
}

}
