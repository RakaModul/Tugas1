<?php

namespace Database\Seeders;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'pmb@kampus.ac.id'], [
            'name' => 'Petugas PMB',
            'password' => Hash::make('password'),
            'role' => 'PMB',
        ]);

        User::updateOrCreate(['email' => 'lkm@kampus.ac.id'], [
            'name' => 'Petugas LKM',
            'password' => Hash::make('password'),
            'role' => 'LKM',
        ]);

        foreach (Prodi::all() as $prodi) {
            User::updateOrCreate(['email' => 'kaprodi'. $prodi->id .'@kampus.ac.id'], [
                'name' => 'Kaprodi ' . $prodi->nama,
                'password' => Hash::make('password'),
                'role' => 'KAPRODI',
                'prodi_id' => $prodi->id,
            ]);
        }
    }
}
