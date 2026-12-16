<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Only create if no admin exists
        if (!User::where('role', 'admin')->exists()) {
            User::create([
                'name'     => 'المدير',
                'email'    => 'ammar.bzns@outlook.com',
                'password' => Hash::make('admin@Sanadat2026'),
                'role'     => 'admin',
            ]);
            $this->command->info('Admin account created: ammar.bzns@outlook.com / admin@Sanadat2026');
        } else {
            $this->command->info('Admin account already exists.');
        }
    }
}
