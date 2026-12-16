<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('role', 'admin')->exists()) {
            $this->command->info('Admin account already exists.');

            return;
        }

        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $name = env('ADMIN_NAME', 'Administrator');
        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'is_approved' => true,
        ]);

        $this->command->info("Admin account created: {$email}");

        if (!env('ADMIN_PASSWORD')) {
            $this->command->warn("Generated admin password: {$password}");
        }
    }
}
