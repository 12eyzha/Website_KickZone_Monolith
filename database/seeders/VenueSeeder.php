<?php

namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel terlebih dahulu
        DB::table('venues')->truncate();

        $venues = [
            [
                'name' => 'Lapangan Futsal Sudimoro',
                'address' => 'Jl. Sudimoro Utara R. Bumi Tandrino No.2, Malang',
                'city' => 'Malang',
                'province' => 'Jawa Timur',
                'price_per_hour' => 100000,
                'rating' => 4,
                'review_count' => 6,
                'popularity' => 95,
                'description' => 'Lapangan futsal berkualitas dengan rumput sintetis terbaru.',
                'facilities' => json_encode(['Rumput Sintetis', 'Pencahayaan LED', 'Parkir Luas', 'Toilet', 'Café']),
                'open_time' => '08:00',
                'close_time' => '22:00',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Futsal Arena Malang City',
                'address' => 'Jl. Soekarno Hatta No. 45, Malang',
                'city' => 'Malang',
                'province' => 'Jawa Timur',
                'price_per_hour' => 120000,
                'rating' => 5,
                'review_count' => 8,
                'popularity' => 88,
                'description' => 'Arena futsal indoor dengan AC dan sound system.',
                'facilities' => json_encode(['AC', 'Sound System', 'Locker', 'Shower', 'Mushola']),
                'open_time' => '07:00',
                'close_time' => '23:00',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // ... data lainnya tetap sama
        ];

        // Insert data ke database
        DB::table('venues')->insert($venues);

        $this->command->info('✅ 8 data venue berhasil ditambahkan ke database!');
    }
}