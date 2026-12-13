<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sekolah.test'],
            [
                'name' => 'Admin Kurikulum',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'nip' => '198501012010011001',
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@sekolah.test'],
            [
                'name' => 'Rina Maharani, S.Kom',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'nip' => '199205142018022002',
            ]
        );

        $this->call(SubjectSeeder::class);
        $this->call(CategorySeeder::class);
    }
}
