<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Laporan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        // [kode, nama, kategori, lokasi, jumlah, kondisi, sensitif, pelapor, deskripsi, waktu]
        $data = [
            ['LP-001', 'AC ruang kelas A201 mati', 'Fasilitas rusak', 'Gedung A Lantai 2', 1, 'diproses', false, 'Ahmad Pramana', 'AC ruang kelas A201 tidak berfungsi.', '2026-11-03 08:15:00'],
            ['LP-002', 'Motor parkir menghalangi jalur keluar', 'Parkiran', 'Parkiran Depan', 2, 'baru', false, 'Budi Santoso', 'Beberapa motor parkir di jalur keluar sehingga jalan tersendat.', '2026-11-04 10:05:00'],
            ['LP-003', 'Pelecehan verbal pada malam hari', 'Pelecehan', 'Parkiran Belakang', 2, 'selesai', true, 'Siti Aisyah', 'Terjadi pelecehan verbal pada malam hari.', '2026-11-04 19:20:00'],
            ['LP-004', 'Perkelahian di lapangan olahraga', 'Kekerasan', 'Lapangan Olahraga', 1, 'baru', true, 'Rina Marlina', 'Terjadi perkelahian antar mahasiswa sore hari.', '2026-11-05 16:40:00'],
        ];

        // [nama, kategori, lokasi, jumlah, kondisi, sensitif]
        $tambahan = [
            ['Lampu koridor lantai 3 mati', 'Fasilitas rusak', 'Gedung B Lantai 3', 1, 'baru', false],
            ['Kran air wastafel bocor', 'Fasilitas rusak', 'Toilet Gedung A', 2, 'baru', false],
            ['Proyektor kelas B105 tidak menyala', 'Fasilitas rusak', 'Gedung B Lantai 1', 1, 'selesai', false],
            ['Mobil parkir di area motor', 'Parkiran', 'Parkiran Samping', 1, 'baru', false],
            ['Palang parkir rusak', 'Parkiran', 'Gerbang Utama', 3, 'diproses', false],
            ['Tempat sampah kantin penuh', 'Kebersihan', 'Kantin', 1, 'selesai', false],
            ['Toilet pria bau', 'Kebersihan', 'Toilet Gedung C', 1, 'baru', false],
            ['Selokan tersumbat', 'Kebersihan', 'Halaman Belakang', 2, 'diproses', false],
            ['CCTV parkiran mati', 'Keamanan', 'Parkiran Depan', 1, 'baru', false],
            ['Orang asing masuk area kampus', 'Keamanan', 'Gerbang Belakang', 2, 'diproses', true],
            ['Kehilangan helm di parkiran', 'Keamanan', 'Parkiran Belakang', 1, 'baru', false],
            ['Pelecehan lewat pesan daring', 'Pelecehan', 'Online', 4, 'baru', true],
            ['Komentar tidak pantas di kelas', 'Pelecehan', 'Gedung A Lantai 1', 1, 'baru', true],
            ['Pemalakan antar mahasiswa', 'Kekerasan', 'Belakang Kantin', 2, 'baru', true],
            ['Colokan listrik kelas berbahaya', 'Lainnya', 'Gedung C Lantai 2', 1, 'selesai', false],
            ['Wifi kampus sering putus', 'Lainnya', 'Perpustakaan', 3, 'diproses', false],
        ];

        $namaPelapor = ['Dewi Lestari', 'Fajar Nugroho', 'Maya Sari', 'Andi Wijaya'];

        foreach ($tambahan as $i => [$nama, $kategori, $lokasi, $bukti, $kondisi, $sensitif]) {
            $data[] = [
                sprintf('LP-%03d', 5 + $i), $nama, $kategori, $lokasi, $bukti, $kondisi, $sensitif,
                $namaPelapor[$i % 4],
                $nama . '. Mohon segera ditindaklanjuti.',
                Carbon::create(2026, 11, 6, 8, 0)->addHours($i * 7)->format('Y-m-d H:i:s'),
            ];
        }

        foreach ($data as [$kode, $nama, $kategori, $lokasi, $bukti, $kondisi, $sensitif, $pelapor, $desk, $waktu]) {
            Laporan::updateOrCreate(['kode' => $kode], [
                'category_id'  => Category::where('name', $kategori)->first()->id,
                'nama'         => $nama,
                'pelapor'      => $pelapor,
                'lokasi'       => $lokasi,
                'jumlah_bukti' => $bukti,
                'kondisi'      => $kondisi,
                'prioritas'    => $sensitif ? 'tinggi' : 'normal',
                'is_sensitif'  => $sensitif,
                'deskripsi'    => $desk,
                'waktu_lapor'  => $waktu,
            ]);
        }
    }
}