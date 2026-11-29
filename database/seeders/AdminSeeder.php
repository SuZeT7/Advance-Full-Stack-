<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 'role' is not mass-assignable (on purpose), so set it directly.
        // firstOrNew on the email means running the seeder twice is safe.
        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->name = 'Admin';
        $admin->password = Hash::make('Admin@123');
        $admin->role = 'admin';
        $admin->save();
    }
}
