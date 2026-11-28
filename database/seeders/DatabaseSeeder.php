<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Mengambil 100% data resmi dari backend Ngrok (kategori, destinasi, ulasan).
     */
    public function run(): void
    {
        $this->call([
            DestinationSeeder::class,
        ]);
    }
}
