<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateDefaultUsersSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = [
            ['name' => 'Test User', 'email' => 'test@example.com', 'password' => 'password'],
            ['name' => 'Admin User', 'email' => 'admin@example.com', 'password' => 'password'],
        ];

        foreach ($users as $u) {
            $existing = User::where('email', $u['email'])->first();
            if (!$existing) {
                User::create([
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'password' => Hash::make($u['password']),
                ]);
            }
        }
    }
}
