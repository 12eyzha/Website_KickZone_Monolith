<?php

namespace Database\Seeders;

use App\Models\Sparring;
use Illuminate\Database\Seeder;

class SparringSeeder extends Seeder
{
    public function run(): void
    {
        $sparrings = [
            [
                'team_name'   => 'Garuda Malang FC',
                'level'       => 'All Levels',
                'match_date' => '2024-11-09',
                'start_time' => '09:00',
                'end_time'   => '11:00',
                'venue_name' => 'Stratifyle Arena Malang',
                'location'   => 'Kota Malang',
                'price'      => 50000,
                'dp'         => 20000,
                'is_featured'=> true,
                'description'=> 'Sparring terbuka untuk semua level.'
            ],
            [
                'team_name'   => 'Arema Legend',
                'level'       => 'Intermediate',
                'match_date' => '2024-11-10',
                'start_time' => '19:00',
                'end_time'   => '21:00',
                'venue_name' => 'Miner Futsal Center',
                'location'   => 'Kota Malang',
                'price'      => 60000,
                'dp'         => 25000,
                'is_featured'=> true,
                'description'=> 'Sparring antar tim berpengalaman.'
            ],
            [
                'team_name'   => 'Makassar United',
                'level'       => 'Beginner',
                'match_date' => '2024-11-11',
                'start_time' => '16:00',
                'end_time'   => '18:00',
                'venue_name' => 'Velocity Sport Hub',
                'location'   => 'Makassar',
                'price'      => 45000,
                'dp'         => 20000,
                'is_featured'=> false,
                'description'=> 'Cocok untuk pemula.'
            ],
            [
                'team_name'   => 'Bandung Striker',
                'level'       => 'Intermediate',
                'match_date' => '2024-11-12',
                'start_time' => '18:30',
                'end_time'   => '20:30',
                'venue_name' => 'Kick Futsal Bandung',
                'location'   => 'Bandung',
                'price'      => 55000,
                'dp'         => 25000,
                'is_featured'=> true,
                'description'=> 'Level menengah ke atas.'
            ],
            [
                'team_name'   => 'Jogja Muda FC',
                'level'       => 'All Levels',
                'match_date' => '2024-11-13',
                'start_time' => '10:00',
                'end_time'   => '12:00',
                'venue_name' => 'Elite Sport Park',
                'location'   => 'Yogyakarta',
                'price'      => 40000,
                'dp'         => 15000,
                'is_featured'=> false,
                'description'=> 'Fun match terbuka.'
            ],
            [
                'team_name'   => 'Jakarta United',
                'level'       => 'Pro',
                'match_date' => '2024-11-14',
                'start_time' => '15:00',
                'end_time'   => '17:00',
                'venue_name' => 'GOR Senayan',
                'location'   => 'Jakarta',
                'price'      => 75000,
                'dp'         => 30000,
                'is_featured'=> true,
                'description'=> 'Untuk tim profesional.'
            ],
            [
                'team_name'   => 'Surabaya Slayer',
                'level'       => 'Intermediate',
                'match_date' => '2024-11-15',
                'start_time' => '20:00',
                'end_time'   => '22:00',
                'venue_name' => 'Brawijaya Futsal',
                'location'   => 'Surabaya',
                'price'      => 55000,
                'dp'         => 25000,
                'is_featured'=> false,
                'description'=> 'Uji mental bertanding.'
            ],
            [
                'team_name'   => 'Bali Warrior',
                'level'       => 'All Levels',
                'match_date' => '2024-11-16',
                'start_time' => '17:00',
                'end_time'   => '19:00',
                'venue_name' => 'Bali Sport Center',
                'location'   => 'Denpasar',
                'price'      => 50000,
                'dp'         => 20000,
                'is_featured'=> true,
                'description'=> 'Sparring terbuka area Bali.'
            ],
        ];

        foreach ($sparrings as $sparring) {
            Sparring::create($sparring);
        }

        $this->command->info('✅ Data Sparring berhasil ditambahkan!');
    }
}
