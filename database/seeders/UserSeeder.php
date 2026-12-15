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
        $comptes = [
            ['name' => 'Admin', 'email' => 'admin@example.com', 'is_admin' => true],
            ['name' => 'Alice', 'email' => 'alice@example.com', 'is_admin' => false],
            ['name' => 'Bob', 'email' => 'bob@example.com', 'is_admin' => false],
            ['name' => 'Charlie', 'email' => 'charlie@example.com', 'is_admin' => false],
            ['name' => 'Diana', 'email' => 'diana@example.com', 'is_admin' => false],
            ['name' => 'Jean', 'email' => 'jean@example.com', 'is_admin' => false],
        ];

        foreach ($comptes as $compte) {

            $user = User::firstOrNew(['email' => $compte['email']]);

            $user->name = $compte['name'];


            $user->password = 'password';

            $user->is_admin = $compte['is_admin'];

            $user->save();
        }
    }
}
