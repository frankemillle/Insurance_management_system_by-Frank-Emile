<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin Kigali',
            'email' => 'admin@insurepro.rw',
            'phone' => '+250788100100',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create agent users
        User::create([
            'name' => 'Jean Pierre Agent',
            'email' => 'agent@insurepro.rw',
            'phone' => '+250788200200',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'Alice Mugisha',
            'email' => 'alice@insurepro.rw',
            'phone' => '+250788300300',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        User::create([
            'name' => 'Test Agent',
            'email' => 'test@example.com',
            'phone' => '+250788400400',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
    }
}
