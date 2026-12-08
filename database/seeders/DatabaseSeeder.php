<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hotspot.local'],
            [
                'name' => 'Administrator Hotspot',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
