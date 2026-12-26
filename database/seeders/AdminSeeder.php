<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'hsaad4420@gmail.com'],
            [
                'name' => 'Hassan',
                'password' => Hash::make('123456789'), // غيّره قبل رفع الموقع
            ]
        );
    }
}
