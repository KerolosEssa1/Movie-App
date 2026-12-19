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
        $users = [
            [
                'name' => 'Zeyad Mohamed',
                'email' => 'zeyad@example.com',
                'phone' => '01000000001',
            ],
            [
                'name' => 'Ahmed Ali',
                'email' => 'ahmed@example.com',
                'phone' => '01000000002',
            ],
            [
                'name' => 'Mohamed Hassan',
                'email' => 'mohamed@example.com',
                'phone' => '01000000003',
            ],
            [
                'name' => 'Sara Ahmed',
                'email' => 'sara@example.com',
                'phone' => '01000000004',
            ],
            [
                'name' => 'Omar Khaled',
                'email' => 'omar@example.com',
                'phone' => '01000000005',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    ...$user,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
