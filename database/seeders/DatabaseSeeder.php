<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@easset.com'],
            [
                'name' => 'admin',
                'user' => 'admin',
                'username' => 'admin',
                'password' => 'admin12345',
                'role' => 'admin',
            ]
        );
    }
}
