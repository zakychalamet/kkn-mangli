<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            [
                'title' => 'Kegiatan Pembangunan Jalan',
                'description' => 'Tim KKN sedang melakukan pembangunan jalan penghubung antar dusun.',
                'image' => 'https://via.placeholder.com/400x300?text=Pembangunan+Jalan',
                'date' => '2024-02-15',
            ],
            [
                'title' => 'Pelatihan Pertanian Organik',
                'description' => 'Petani lokal mengikuti pelatihan cara bertani secara organik.',
                'image' => 'https://via.placeholder.com/400x300?text=Pertanian+Organik',
                'date' => '2024-02-10',
            ],
            [
                'title' => 'Pemberdayaan UMKM',
                'description' => 'Program pelatihan membuat kerajinan tangan dan manajemen usaha.',
                'image' => 'https://via.placeholder.com/400x300?text=Pemberdayaan+UMKM',
                'date' => '2024-02-08',
            ],
            [
                'title' => 'Kegiatan Penghijauan',
                'description' => 'Masyarakat bersama KKN menanam pohon di lahan kosong desa.',
                'image' => 'https://via.placeholder.com/400x300?text=Penghijauan',
                'date' => '2024-02-05',
            ],
            [
                'title' => 'Penyuluhan Kesehatan',
                'description' => 'Tenaga kesehatan memberikan penyuluhan tentang gizi seimbang.',
                'image' => 'https://via.placeholder.com/400x300?text=Penyuluhan+Kesehatan',
                'date' => '2024-02-03',
            ],
            [
                'title' => 'Program Literasi Digital',
                'description' => 'Anak-anak desa belajar menggunakan komputer dan internet.',
                'image' => 'https://via.placeholder.com/400x300?text=Literasi+Digital',
                'date' => '2024-02-01',
            ],
            [
                'title' => 'Gotong Royong Pembersihan',
                'description' => 'Masyarakat bersama membersihkan saluran air desa.',
                'image' => 'https://via.placeholder.com/400x300?text=Gotong+Royong',
                'date' => '2024-01-28',
            ],
            [
                'title' => 'Pemberian Bantuan Pendidikan',
                'description' => 'Pemberian beasiswa dan perlengkapan sekolah untuk anak kurang mampu.',
                'image' => 'https://via.placeholder.com/400x300?text=Bantuan+Pendidikan',
                'date' => '2024-01-25',
            ],
            [
                'title' => 'Musyawarah Masyarakat',
                'description' => 'Dialog bersama masyarakat untuk menentukan prioritas program KKN.',
                'image' => 'https://via.placeholder.com/400x300?text=Musyawarah',
                'date' => '2024-01-20',
            ],
            [
                'title' => 'Pelatihan Membuat Kompos',
                'description' => 'Tim KKN mengajarkan cara membuat pupuk kompos dari limbah organik.',
                'image' => 'https://via.placeholder.com/400x300?text=Membuat+Kompos',
                'date' => '2024-01-18',
            ],
            [
                'title' => 'Acara Perkenalan KKN',
                'description' => 'Upacara pembukaan dan perkenalan tim KKN dengan masyarakat desa.',
                'image' => 'https://via.placeholder.com/400x300?text=Perkenalan+KKN',
                'date' => '2024-01-15',
            ],
            [
                'title' => 'Kunjungan Lapangan',
                'description' => 'Tim melakukan survey lokasi untuk perencanaan program infrastruktur.',
                'image' => 'https://via.placeholder.com/400x300?text=Kunjungan+Lapangan',
                'date' => '2024-01-10',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }
    }
}
