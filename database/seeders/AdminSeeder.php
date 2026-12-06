<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Find the admin by email (or create it), then set the other fields
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('Admin@123'),
            ]
        );

        // "role" is not in $fillable (so no form can mass-assign it),
        // so we set it directly here
        $admin->role = 'admin';
        $admin->save();
    }
}
