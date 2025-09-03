<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'admin',
            'password' => Hash::make('admin123'), // ✅ hash password dengan benar
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'pelanggan',
            'password' => Hash::make('pelanggan123'), // ✅ juga hash password
            'role' => 'pelanggan',
        ]);
    }
}
