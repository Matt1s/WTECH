<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {

        $user = User::create([
                'email' => 'mattpakan@pakan.com',
                'password' => Hash::make('12345678'),
                'role' => '1'
            ]);

        $user = User::create([
                'email' => 'ahoj@gmail.com',
                'password' => Hash::make('123456789'),
                'role' => '1'
            ]);
        }
}
