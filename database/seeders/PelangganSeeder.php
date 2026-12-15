<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'widhi',
            'email' => 'widhi@gmail.com',
            'password' => bcrypt('widhi123'),
            'role' => 'pelanggan',
        ]);
    }
}
