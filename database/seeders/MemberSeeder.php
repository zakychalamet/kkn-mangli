<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Budi Santoso',
                'nim' => '2021001',
                'major' => 'Teknik Informatika',
                'position' => 'Koordinator KKN',
                'description' => 'Mahasiswa semester akhir yang memimpin pelaksanaan KKN di Desa Mangli.',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'nim' => '2021002',
                'major' => 'Pertanian',
                'position' => 'Wakil Koordinator',
                'description' => 'Ahli dalam program pertanian berkelanjutan dan pemberdayaan petani lokal.',
            ],
            [
                'name' => 'Ahmad Wijaya',
                'nim' => '2021003',
                'major' => 'Teknik Sipil',
                'position' => 'Bidang Infrastruktur',
                'description' => 'Menangani proyek pembangunan jalan dan jembatan desa.',
            ],
            [
                'name' => 'Dewi Lestari',
                'nim' => '2021004',
                'major' => 'Pendidikan Masyarakat',
                'position' => 'Bidang Pendidikan',
                'description' => 'Mengkoordinir program pelatihan dan penyuluhan masyarakat.',
            ],
            [
                'name' => 'Reza Pratama',
                'nim' => '2021005',
                'major' => 'Ekonomi',
                'position' => 'Bidang Ekonomi',
                'description' => 'Fokus pada pengembangan usaha mikro dan kecil masyarakat.',
            ],
            [
                'name' => 'Lia Handayani',
                'nim' => '2021006',
                'major' => 'Lingkungan',
                'position' => 'Bidang Lingkungan',
                'description' => 'Program pelestarian lingkungan dan penghijauan desa.',
            ],
            [
                'name' => 'Hendra Gunawan',
                'nim' => '2021007',
                'major' => 'Teknologi Informasi',
                'position' => 'Bidang IT',
                'description' => 'Mengelola website dan sistem informasi desa.',
            ],
            [
                'name' => 'Nita Ramadhani',
                'nim' => '2021008',
                'major' => 'Kesehatan Masyarakat',
                'position' => 'Bidang Kesehatan',
                'description' => 'Program kesehatan dan penyuluhan gizi masyarakat.',
            ],
            [
                'name' => 'Adi Kusuma',
                'nim' => '2021009',
                'major' => 'Seni dan Budaya',
                'position' => 'Bidang Budaya',
                'description' => 'Melestarikan budaya lokal dan kesenian tradisional desa.',
            ],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
