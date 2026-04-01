<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Alice Administrateur',
                'email' => 'admin@edumanage.test',
                'phone' => '90000001',
                'role' => 'admin',
            ],
            [
                'name' => 'Sarah Secretariat',
                'email' => 'secretariat@edumanage.test',
                'phone' => '90000002',
                'role' => 'secretary',
            ],
            [
                'name' => 'Mariam Comptable',
                'email' => 'finance@edumanage.test',
                'phone' => '90000003',
                'role' => 'accountant',
            ],
            [
                'name' => 'Yao Enseignant',
                'email' => 'teacher@edumanage.test',
                'phone' => '90000004',
                'role' => 'teacher',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    ...$user,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ],
            );
        }
    }
}
