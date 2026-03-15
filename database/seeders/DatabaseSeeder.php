<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create default admin user
        User::updateOrCreate(
            ['email' => 'mahfuz.sks@outlook.com'],
            [
                'name' => 'Mahfuz',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            DivisionSeeder::class,
            AccessorySeeder::class,
            AppointmentSeeder::class,
            AccessoryIssueSeeder::class,
        ]);
    }
}