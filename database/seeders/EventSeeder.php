<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Pim Match Futsal "Main Bareng Seru"',
                'subtitle' => 'Main Bareng Komunitas Futsal Malang',
                'category' => 'Mini Soccer',
                'level' => 'All Levels',
                'event_date' => '2024-11-09',
                'event_time' => '9:00 – 17:00',
                'location' => 'Stratifyle Series – Lapangan A, Kota Malang',
                'description' => 'Event futsal seru untuk semua kalangan. Cocok untuk pemula hingga advanced. Ayo bergabung dan rasakan keseruannya!',
                'participant_count' => 15,
                'max_participants' => 24,
                'price' => 50000,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Main Bareng Malam Minggu – Santai Tapi Seru',
                'subtitle' => 'Futsal Santai Akhir Pekan',
                'category' => 'Mini Soccer',
                'level' => 'Beginner',
                'event_date' => '2024-11-10',
                'event_time' => '19:00 – 22:00',
                'location' => 'Miner Fiscal Center - Lapangan A, Kota Malang',
                'description' => 'Main futsal santai di malam minggu, cocok untuk melepas penat setelah seminggu bekerja.',
                'participant_count' => 8,
                'max_participants' => 20,
                'price' => 40000,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Friendly Match Cityball Futsal Cup',
                'subtitle' => 'Turnamen Persahabatan Antar Komunitas',
                'category' => 'Futsal Competition',
                'level' => 'Intermediate - Pro',
                'event_date' => '2024-11-11',
                'event_time' => '9:00 – 17:00',
                'location' => 'Cityball Arena – Lapangan A, Kota Malang',
                'description' => 'Turnamen futsal persahabatan antar komunitas. Hadiah menarik menanti!',
                'participant_count' => 18,
                'max_participants' => 32,
                'price' => 75000,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Friendly Match – Komunitas Makassar United',
                'subtitle' => 'Komunitas Futsal Makassar',
                'category' => 'Community Match',
                'level' => 'Beginner – Intermediate',
                'event_date' => '2024-11-12',
                'event_time' => '9:00 – 17:00',
                'location' => 'Velocity Sport Hub, Kota Makassar',
                'description' => 'Ajang silaturahmi komunitas Makassar United dengan format fun match.',
                'participant_count' => 12,
                'max_participants' => 20,
                'price' => 45000,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'After Office Main Bareng – Lepas Penat, Gas Lapangan!',
                'subtitle' => 'Futsal Setelah Jam Kerja',
                'category' => 'Futsal',
                'level' => 'Beginner – Intermediate',
                'event_date' => '2024-11-13',
                'event_time' => '18:30 – 21:30',
                'location' => 'Kicked Futsal Spot, Kota Bandung',
                'description' => 'Setelah kerja, yuk gas lapangan! Event ini cocok untuk karyawan yang ingin berolahraga setelah jam kerja.',
                'participant_count' => 6,
                'max_participants' => 16,
                'price' => 35000,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'Main Bareng Komunitas di Elite Sport Park',
                'subtitle' => 'Komunitas Futsal Yogyakarta',
                'category' => 'Community Match',
                'level' => 'All Levels',
                'event_date' => '2024-11-14',
                'event_time' => '10:00 – 13:00',
                'location' => 'Elite Sport Park, Yogyakarta',
                'description' => 'Komunitas futsal Yogyakarta mengadakan event main bareng di Elite Sport Park. Terbuka untuk umum.',
                'participant_count' => 10,
                'max_participants' => 24,
                'price' => 30000,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'Turnamen Futsal Corporate Cup',
                'subtitle' => 'Kompetisi Antar Perusahaan',
                'category' => 'Corporate Competition',
                'level' => 'Intermediate - Pro',
                'event_date' => '2024-11-15',
                'event_time' => '8:00 – 18:00',
                'location' => 'GOR Sengkaling, Malang',
                'description' => 'Turnamen futsal eksklusif untuk perusahaan. Tingkatkan teamwork dan kesehatan karyawan.',
                'participant_count' => 25,
                'max_participants' => 40,
                'price' => 100000,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Futsal Academy Training',
                'subtitle' => 'Pelatihan Futsal untuk Pemula',
                'category' => 'Training',
                'level' => 'Beginner',
                'event_date' => '2024-11-16',
                'event_time' => '14:00 – 17:00',
                'location' => 'Sport Center Brawijaya, Malang',
                'description' => 'Pelatihan futsal dasar dengan coach berpengalaman. Cocok untuk yang baru mulai bermain futsal.',
                'participant_count' => 8,
                'max_participants' => 12,
                'price' => 60000,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        $this->command->info('✅ 8 data event berhasil ditambahkan ke database!');
    }
}