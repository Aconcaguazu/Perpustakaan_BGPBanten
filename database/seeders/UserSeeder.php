<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Sava',
                'email' => 'sava@gmail.com',
                'username' => 'admin',
                'password' => Hash::make('123'),
                'level' => 'Admin',
            ],
        ];

        User::insert($data);
    }
}