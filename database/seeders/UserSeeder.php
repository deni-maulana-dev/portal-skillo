<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Administrator',
                'username' => 'admin_skillo',
                'role' => 'admin',
                'password' => Hash::make('password123')
            ],
            [
                'name' => 'Guru Skillo',
                'username' => 'guru_skillo',
                'role' => 'guru',
                'password' => Hash::make('password123')
            ]
        ]);
    }
}