<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        ['username' => 'admin'],
        [
            'name' => 'System Administrator',
            'email' => 'admin@hrms.local',
            'username'=>'admin',
            'mobile' => '9999999999',
            'role' => 'admin',
            'password' => Hash::make('admin@123'),
        ]
    );
    }
}
