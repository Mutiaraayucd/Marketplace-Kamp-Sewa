<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'developer@kampsewa.test'],
            [
                'name' => 'Developer KampSewa',
                'password' => Hash::make('password123'),
                'type' => 1,
                'nomor_telephone' => '081111111111',
                'tanggal_lahir' => '2000-01-01',
                'foto' => 'Belum Di isi',
                'status' => 'active',
                'background' => 'Belum Di isi',
                'jenis_kelamin' => 'Laki-laki',
                'name_store' => 'KampSewa Developer',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@kampsewa.test'],
            [
                'name' => 'Customer KampSewa',
                'password' => Hash::make('password123'),
                'type' => 0,
                'nomor_telephone' => '082222222222',
                'tanggal_lahir' => '2001-02-02',
                'foto' => 'Belum Di isi',
                'status' => 'active',
                'background' => 'Belum Di isi',
                'jenis_kelamin' => 'Perempuan',
                'name_store' => 'KampSewa Outdoor',
            ]
        );
    }
}
