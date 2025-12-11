<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cofesolution.com'], 
            [
                'name' => 'Admin',
                'password' => Hash::make('qwer1234'), 
                'email_verified_at' => now(),
            ]
        );
        // $users = [
        //     [
        //         'name' => 'Akash Verma',
        //         'email' => 'akash@example.com',
        //         'password' => 'qwer1234',
        //     ],
        //     [
        //         'name' => ' Mohit Sharma',
        //         'email' => 'mohit@example.com',
        //         'password' => 'qwer1234',
        //     ],
        // ];

        // foreach ($users as $data) {
        //     User::firstOrCreate(
        //         ['email' => $data['email']],
        //         [
        //             'name' => $data['name'],
        //             'password' => Hash::make($data['password']),
        //             'email_verified_at' => now(),
        //         ]
        //     );
        // }
    }
}
