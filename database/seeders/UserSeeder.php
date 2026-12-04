<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'admin@portaleventos.pt',
            'password' => Hash::make(config('services.demo.admin_password', 'admin')),
            'isAdmin' => true,
        ]);

        DB::table('users')->insert([
            'name' => 'client',
            'email' => 'client@portaleventos.pt',
            'password' => Hash::make(config('services.demo.client_password', 'client')),
        ]);
    }
}
