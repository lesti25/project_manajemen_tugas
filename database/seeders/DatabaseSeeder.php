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
        User::create([
            'name'     => 'Lesti',
            'email'    => 'admin@gmail.com',
            'jabatan'  => 'Admin',
            'password' => Hash::make('123123123'),
            'is_tugas' => false,
        ]);

        User::create([
            'name'     => 'tono',
            'email'    => 'tono@gmail.com',
            'jabatan'  => 'Karyawan',
            'password' => Hash::make('123123123'),
            'is_tugas' => false,
        ]);

    }
}