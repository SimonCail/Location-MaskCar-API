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
        $admin = User::factory([
            'nom' => 'Robert',
            'prenom' => 'Duchmol',
            'email' => 'robert.duchmol@domain.fr',
            'password' => Hash::make('GrosSecret123'),
        ])->create();
    }
}
