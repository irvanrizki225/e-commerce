<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@bangunku.id'],
            ['name' => 'Pelanggan Demo', 'password' => Hash::make(env('DEMO_PASSWORD', 'password'))],
        );
    }
}
