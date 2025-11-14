<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory;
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
        $factory = Factory::create();
        $users = [
            [
                'name' => $factory->name(),
                'email' => $factory->unique()->email(),
                'password' => Hash::make('123'),
                'role' => 'admin',
            ],
            [
                'name' => $factory->name(),
                'email' => $factory->unique()->email(),
                'password' => Hash::make('123'),
                'role' => 'waiter',
            ],
            [
                'name' => $factory->name(),
                'email' => $factory->unique()->email(),
                'password' => Hash::make('123'),
                'role' => 'kasir',
            ],
            [
                'name' => $factory->name(),
                'email' => $factory->unique()->email(),
                'password' => Hash::make('123'),
                'role' => 'owner',
            ]
        ];

        foreach($users as $user) {
            User::create($user);
        }
    }
}
