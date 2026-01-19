<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'phone' => '01700000000',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'General Staff',
            'email' => 'staff@gmail.com',
            'phone' => '01800000000',
            'password' => bcrypt('12345678'),
            'role' => 'staff',
            'permissions' => ['products', 'categories']
        ]);
    }
}