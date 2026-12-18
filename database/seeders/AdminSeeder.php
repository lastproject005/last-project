<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@pkbmmesra.sch.id'], [
            'name' => 'Admin PKBM MESRA',
            'password' => Hash::make('MesraAdmin2027'),
            'is_active' => true,
        ]);
    }
}
