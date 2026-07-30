<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin Toko',
            'email' => 'admin@toko.com',
            'phone' => '081234567890',
            'address' => 'Kantor Pusat Rotiku, Jakarta',
        ]);

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@pelanggan.com',
        ]);

        User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@pelanggan.com',
        ]);

        User::factory(8)->create();
    }
}
