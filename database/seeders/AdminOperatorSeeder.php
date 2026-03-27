<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminOperatorSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'name' => 'Admin System',
            'username' => 'admin',
            'email' => 'admin@example.local',
            'password' => 'password123',
            'phone' => '081234567890',
        ];

        $payload = [
            'name' => $defaults['name'],
            'username' => $defaults['username'],
            'email' => $defaults['email'],
            'phone' => $defaults['phone'],
            'password' => Hash::make($defaults['password']),
            'is_active' => true,
        ];

        $user = User::query()
            ->where('email', $defaults['email'])
            ->orWhere('username', $defaults['username'])
            ->first();

        if ($user instanceof User) {
            $user->fill($payload);
            $user->save();
        } else {
            $user = User::query()->create($payload);
        }

        $user->syncRoles(['operator']);

        $this->command?->info('Admin operator seeded: ' . $defaults['email']);
    }
}
