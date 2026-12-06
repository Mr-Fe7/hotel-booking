<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['login' => 'Admin'],
            [
                'name' => 'Администратор',
                'email' => 'admin@example.test',
                'phone' => '+79990000000',
                'password' => 'Admin@Hotel',
                'is_admin' => true,
            ]
        );
    }
}
