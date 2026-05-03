<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AmloSeeder::class,
        ]);

        // Demo users
        User::factory()->create([
            'name' => 'Ahmad Nugroho',
            'email' => 'officer@amlo.com',
            'role' => 'officer',
        ]);

        User::factory()->create([
            'name' => 'Ratna Sari',
            'email' => 'lead@amlo.com',
            'role' => 'lead',
        ]);

        User::factory()->create([
            'name' => 'Dr. Hendra Wijaya',
            'email' => 'ho@amlo.com',
            'role' => 'ho',
        ]);
    }
}
