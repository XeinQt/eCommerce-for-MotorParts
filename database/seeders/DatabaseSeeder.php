<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Ensure we only have 1 admin and 1 user account after seeding
        // (This will remove any other users that may have been created previously.)
        // Login form requires a valid email format, so we seed valid emails.
        $adminEmail = 'admin@autohubs.com';
        $userEmail = 'iuser@autohubs.com';

        User::whereNotIn('email', [$adminEmail, $userEmail])->delete();

        // Create Admin User
        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create Regular User
        User::updateOrCreate(
            ['email' => $userEmail],
            [
                'name' => 'User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // Seed Products
        $this->call([
            ProductSeeder::class,
        ]);
    }
}
