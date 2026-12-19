<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_DEFAULT_EMAIL', 'admin@bawaslu.local');

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = env('ADMIN_DEFAULT_PASSWORD');
        $generated = false;

        if (! $password) {
            $password = Str::password(16);
            $generated = true;
        }

        User::create([
            'name' => 'Super Admin',
            'email' => $email,
            'nip' => env('ADMIN_DEFAULT_NIP', 'ADMIN001'),
            'password' => Hash::make($password),
            'role' => 'admin',
            'is_active' => true,
        ]);

        if ($generated && $this->command) {
            $this->command->warn("Admin dibuat ({$email}) dengan password acak: {$password}");
        }
    }
}
