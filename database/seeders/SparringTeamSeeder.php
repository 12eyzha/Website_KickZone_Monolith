<?php

namespace Database\Seeders;

use App\Models\SparringTeam;
use Illuminate\Database\Seeder;

class SparringTeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            [
                'team_name' => 'Croatia Team',
                'level' => 4,
                'skill_level' => 'Intermediate',
                'match_date' => '2024-11-09',
                'match_time' => '9:00 - 17:00',
                'location' => 'Lapangan ASKA FUTSAL CAMP',
                'description' => 'Tim berpengalaman, mencari lawan untuk sparring rutin. Cocok untuk tim dengan level menengah hingga atas.',
                'member_count' => 4,
                'max_members' => 5,
                'contact_method' => 'whatsapp',
                'contact_info' => '+628123456789',
                'is_active' => true,
            ],
            [
                'team_name' => 'SIGMA FC',
                'level' => 3,
                'skill_level' => 'Beginner - Intermediate',
                'match_date' => '2024-11-10',
                'match_time' => '10:00 - 16:00',
                'location' => 'Lapangan ABC Restu Sport Center',
                'description' => 'Tim pemula yang sedang berkembang, terbuka untuk semua kalangan. Fokus pada improvement dan fun.',
                'member_count' => 3,
                'max_members' => 5,
                'contact_method' => 'whatsapp',
                'contact_info' => '+628234567890',
                'is_active' => true,
            ],
            [
                'team_name' => 'OTOGROUP Futsal Team',
                'level' => 5,
                'skill_level' => 'Advanced',
                'match_date' => '2024-11-08',
                'match_time' => '19:00 - 22:00',
                'location' => 'Lapangan 5, Durenan Futsal',
                'description' => 'Tim tingkat lanjut, sering mengikuti turnamen. Mencari lawan yang kompetitif untuk persiapan kompetisi.',
                'member_count' => 5,
                'max_members' => 5,
                'contact_method' => 'whatsapp',
                'contact_info' => '+628345678901',
                'is_active' => true,
            ],
            [
                'team_name' => 'ROCKET',
                'level' => 4,
                'skill_level' => 'Intermediate',
                'match_date' => '2024-11-09',
                'match_time' => '14:00 - 18:00',
                'location' => 'OnFire Sports',
                'description' => 'Tim dengan strategi cepat dan agresif. Mencari lawan yang tangguh untuk meningkatkan kemampuan taktik.',
                'member_count' => 2,
                'max_members' => 5,
                'contact_method' => 'whatsapp',
                'contact_info' => '+628456789012',
                'is_active' => true,
            ],
            [
                'team_name' => 'Mudah FC',
                'level' => 2,
                'skill_level' => 'Beginner',
                'match_date' => '2024-11-10',
                'match_time' => '08:00 - 12:00',
                'location' => 'Lapangan Infinity, Gorontalo Mini Soccer Utama Jaya',
                'description' => 'Tim baru, fokus pada pengembangan dan kesenangan. Sangat welcome untuk pemula.',
                'member_count' => 1,
                'max_members' => 5,
                'contact_method' => 'whatsapp',
                'contact_info' => '+628567890123',
                'is_active' => true,
            ],
            [
                'team_name' => 'MIT FC',
                'level' => 5,
                'skill_level' => 'Advanced',
                'match_date' => '2024-11-09',
                'match_time' => '20:00 - 23:00',
                'location' => 'Work Sports Hub',
                'description' => 'Tim kompetitif dengan track record bagus. Mencari sparring untuk persiapan turnamen besar.',
                'member_count' => 5,
                'max_members' => 5,
                'contact_method' => 'whatsapp',
                'contact_info' => '+628678901234',
                'is_active' => true,
            ],
        ];

        foreach ($teams as $team) {
            SparringTeam::create($team);
        }

        $this->command->info('✅ 6 data sparring team berhasil ditambahkan!');
    }
}