<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'roi@versailles.fr'],
            [
                'name' => 'Louis XIV',
                'password' => Hash::make(env('ADMIN_PASSWORD')),
                'role' => 'admin',
                'company' => 'Royaume de France',
                'job' => 'Roi',
                'phone' => '0102030405'
            ]
        );
    }
}
