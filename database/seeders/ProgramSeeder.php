<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Program Infrastruktur',
                'description' => 'Pembangunan dan perbaikan infrastruktur desa seperti jalan, jembatan, dan sarana publik. Program ini dirancang untuk meningkatkan aksesibilitas dan kualitas hidup masyarakat desa.',
                'icon' => '🏗️',
                'status' => 'Sedang Berjalan',
                'start_date' => '2024-01-15',
                'end_date' => '2024-06-15',
            ],
            [
                'title' => 'Program Pendidikan',
                'description' => 'Pelatihan dan penyuluhan pendidikan untuk meningkatkan kualitas sumber daya manusia. Meliputi pembelajaran keterampilan, literasi digital, dan pengembangan akademik anak-anak desa.',
                'icon' => '🎓',
                'status' => 'Sedang Berjalan',
                'start_date' => '2024-01-20',
                'end_date' => '2024-05-20',
            ],
            [
                'title' => 'Program Ekonomi',
                'description' => 'Pengembangan usaha mikro dan kecil untuk meningkatkan ekonomi masyarakat lokal. Program ini mencakup pelatihan keterampilan, pendampingan usaha, dan akses modal.',
                'icon' => '💼',
                'status' => 'Sedang Berjalan',
                'start_date' => '2024-02-01',
                'end_date' => '2024-06-01',
            ],
            [
                'title' => 'Program Lingkungan',
                'description' => 'Pelestarian lingkungan dan penghijauan untuk keberlanjutan ekologis desa. Termasuk program penanaman pohon, pengelolaan sampah, dan konservasi sumber air.',
                'icon' => '🌱',
                'status' => 'Sedang Berjalan',
                'start_date' => '2024-01-10',
                'end_date' => '2024-06-30',
            ],
            [
                'title' => 'Program Kesehatan',
                'description' => 'Penyuluhan kesehatan dan gizi untuk meningkatkan kesadaran masyarakat. Program meliputi pemeriksaan kesehatan gratis, vaksinasi, dan edukasi pola hidup sehat.',
                'icon' => '⚕️',
                'status' => 'Sedang Berjalan',
                'start_date' => '2024-01-25',
                'end_date' => '2024-05-25',
            ],
            [
                'title' => 'Program Pemberdayaan Wanita',
                'description' => 'Pelatihan keterampilan untuk pemberdayaan ekonomi dan sosial wanita desa. Mencakup pelatihan keahlian, manajemen usaha, dan kelompok tabungan.',
                'icon' => '👩‍💼',
                'status' => 'Selesai',
                'start_date' => '2023-11-01',
                'end_date' => '2024-01-31',
            ],
        ];

        foreach ($programs as $program) {
            Program::create($program);
        }
    }
}
