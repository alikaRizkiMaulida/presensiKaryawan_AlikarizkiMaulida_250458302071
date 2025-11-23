<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'          => 'admin',
            'alamat'        => 'bogor',
            'jenis_kelamin' => 'male',
            'jabatan'       => 'It Consultan',
            'email'         => 'admin@gmail.com',
            'password'      => bcrypt('password'),
            'role'          => 'admin',
        ]);

        User::create([
            'name'          => 'karyawan',
            'alamat'        => 'sunda kelapa',
            'jenis_kelamin' => 'male',
            'jabatan'       => 'staff',
            'email'         => 'karyawan@gmail.com',
            'password'      => bcrypt('password'),
            'role'          => 'karyawan',
        ]);
    }
}
