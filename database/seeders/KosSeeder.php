<?php

namespace Database\Seeders;

use App\Models\FasilitasKos;
use App\Models\FotoKos;
use App\Models\Kos;
use App\Models\PemilikKos;
use App\Models\Penghuni;
use App\Models\UlasanKos;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KosSeeder extends Seeder
{
    /**
     * Seed data pemilik kos, kos, fasilitas, foto, ulasan, dan contoh penghuni.
     */
    public function run(): void
    {
        $pemilikData = [
            'suroso' => [
                'nama'     => 'Pak Haji Suroso',
                'email'    => 'suroso@kosera.id',
                'password' => Hash::make('password123'),
                'no_wa'    => '6281234567890',
                'foto'     => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80',
            ],
            'sari' => [
                'nama'     => 'Ibu Sari Dewi',
                'email'    => 'sari@kosera.id',
                'password' => Hash::make('password123'),
                'no_wa'    => '6289876543210',
                'foto'     => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&q=80',
            ],
            'budi' => [
                'nama'     => 'Pak Budi Santoso',
                'email'    => 'budi@kosera.id',
                'password' => Hash::make('password123'),
                'no_wa'    => '6285555111222',
                'foto'     => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&q=80',
            ],
            'ahmad' => [
                'nama'     => 'Pak Ahmad Fauzi',
                'email'    => 'ahmad@kosera.id',
                'password' => Hash::make('password123'),
                'no_wa'    => '6281122334455',
                'foto'     => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80',
            ],
            'nurhayati' => [
                'nama'     => 'Ibu Nurhayati',
                'email'    => 'nurhayati@kosera.id',
                'password' => Hash::make('password123'),
                'no_wa'    => '6287788991100',
                'foto'     => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80',
            ],
            'hendra' => [
                'nama'     => 'Pak Drs. Hendra Wijaya',
                'email'    => 'hendra@kosera.id',
                'password' => Hash::make('password123'),
                'no_wa'    => '6281309876543',
                'foto'     => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&q=80',
            ],
        ];

        $pemilikMap = [];
        foreach ($pemilikData as $key => $data) {
            $pemilikMap[$key] = PemilikKos::firstOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        $daftarKos = [
            [
                'pemilik_key'    => 'suroso',
                'nama'           => 'Kos Melati Putih',
                'slug'           => 'kos-melati-putih',
                'alamat'         => 'Jl. Melati No. 12, Kec. Lowokwaru, Malang',
                'kota'           => 'Malang',
                'harga'          => 750000,
                'tipe'           => 'Putra',
                'rating'         => 4.8,
                'total_ulasan'   => 24,
                'jarak'          => '0.3 km dari kampus',
                'luas_kamar'     => '3x4 m',
                'tersedia'       => true,
                'foto_utama'     => 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80',
                'populer'        => true,
                'foto_galeri'    => [
                    'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80',
                    'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
                    'https://images.unsplash.com/photo-1560448204-603b3fc33ddc?w=800&q=80',
                ],
                'fasilitas_kamar' => ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari', 'Meja Belajar'],
                'fasilitas_umum'  => ['Parkir Motor', 'CCTV', 'Dapur Bersama', 'Ruang Tamu'],
                'ulasan'          => [
                    ['nama_pengulas' => 'Andi P.', 'bintang' => 5, 'komentar' => 'Kamarnya bersih dan nyaman, pemiliknya ramah. Sangat recommended!'],
                    ['nama_pengulas' => 'Rina M.', 'bintang' => 5, 'komentar' => 'Lokasi strategis, dekat kampus dan angkot. WiFi kencang.'],
                    ['nama_pengulas' => 'Doni S.', 'bintang' => 4, 'komentar' => 'Harganya worth it, fasilitas lengkap. Hanya AC kadang berisik.'],
                ],
            ],
            [
                'pemilik_key'    => 'sari',
                'nama'           => 'Kos Grand Permata',
                'slug'           => 'kos-grand-permata',
                'alamat'         => 'Jl. Soekarno Hatta No. 45, Kec. Blimbing, Malang',
                'kota'           => 'Malang',
                'harga'          => 1200000,
                'tipe'           => 'Putri',
                'rating'         => 4.6,
                'total_ulasan'   => 18,
                'jarak'          => '0.7 km dari pusat kota',
                'luas_kamar'     => '4x5 m',
                'tersedia'       => true,
                'foto_utama'     => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
                'populer'        => true,
                'foto_galeri'    => [
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
                    'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
                    'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
                ],
                'fasilitas_kamar' => ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur Spring Bed', 'Lemari 2 Pintu', 'Meja Rias', 'TV'],
                'fasilitas_umum'  => ['Parkir Motor', 'Parkir Mobil', 'CCTV', 'Laundry', 'Dapur Bersama', 'Ruang Tamu', 'Taman'],
                'ulasan'          => [
                    ['nama_pengulas' => 'Maya K.', 'bintang' => 5, 'komentar' => 'Kos terbaik yang pernah aku tinggali! Bersih, aman, dan nyaman.'],
                    ['nama_pengulas' => 'Fitri A.', 'bintang' => 4, 'komentar' => 'Fasilitas lengkap, pemilik responsif. Harganya agak mahal tapi worth it.'],
                ],
            ],
            [
                'pemilik_key'    => 'budi',
                'nama'           => 'Kos Sejahtera Indah',
                'slug'           => 'kos-sejahtera-indah',
                'alamat'         => 'Jl. Veteran No. 7, Kec. Sukun, Malang',
                'kota'           => 'Malang',
                'harga'          => 450000,
                'tipe'           => 'Campur',
                'rating'         => 4.3,
                'total_ulasan'   => 11,
                'jarak'          => '1.2 km dari kampus',
                'luas_kamar'     => '3x3 m',
                'tersedia'       => true,
                'foto_utama'     => 'https://images.unsplash.com/photo-1560448204-603b3fc33ddc?w=800&q=80',
                'populer'        => false,
                'foto_galeri'    => [
                    'https://images.unsplash.com/photo-1560448204-603b3fc33ddc?w=800&q=80',
                    'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80',
                ],
                'fasilitas_kamar' => ['WiFi', 'Kasur', 'Lemari', 'Kipas Angin'],
                'fasilitas_umum'  => ['Parkir Motor', 'Dapur Bersama', 'Kamar Mandi Bersama'],
                'ulasan'          => [
                    ['nama_pengulas' => 'Reza F.', 'bintang' => 4, 'komentar' => 'Harga ekonomis, cocok untuk mahasiswa. Lokasi agak jauh dari kampus.'],
                    ['nama_pengulas' => 'Tono W.', 'bintang' => 4, 'komentar' => 'Bersih dan aman. Pemilik baik hati.'],
                ],
            ],
            [
                'pemilik_key'    => 'ahmad',
                'nama'           => 'Kos Bintang Timur',
                'slug'           => 'kos-bintang-timur',
                'alamat'         => 'Jl. Diponegoro No. 23, Kec. Klojen, Malang',
                'kota'           => 'Malang',
                'harga'          => 900000,
                'tipe'           => 'Putra',
                'rating'         => 4.7,
                'total_ulasan'   => 32,
                'jarak'          => '0.5 km dari pusat kota',
                'luas_kamar'     => '4x4 m',
                'tersedia'       => true,
                'foto_utama'     => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
                'populer'        => true,
                'foto_galeri'    => [
                    'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
                    'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80',
                ],
                'fasilitas_kamar' => ['WiFi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari', 'Meja Belajar', 'Kulkas Mini'],
                'fasilitas_umum'  => ['Parkir Motor', 'Parkir Mobil', 'CCTV', 'Laundry', 'Gym', 'Ruang Tamu'],
                'ulasan'          => [
                    ['nama_pengulas' => 'Bagas P.', 'bintang' => 5, 'komentar' => 'Strategis banget, dekat semua tempat. Fasilitas gym-nya bonus!'],
                    ['nama_pengulas' => 'Irfan H.', 'bintang' => 5, 'komentar' => 'Kulkas mini di kamar sangat berguna. Recommended buat yang kerja!'],
                    ['nama_pengulas' => 'Joko W.', 'bintang' => 4, 'komentar' => 'Nyaman dan aman. Parkir mobil jadi nilai plus.'],
                ],
            ],
            [
                'pemilik_key'    => 'nurhayati',
                'nama'           => 'Kos Nyaman Jaya',
                'slug'           => 'kos-nyaman-jaya',
                'alamat'         => 'Jl. Hamid Rusdi No. 15, Kec. Kedungkandang, Malang',
                'kota'           => 'Malang',
                'harga'          => 500000,
                'tipe'           => 'Putri',
                'rating'         => 4.1,
                'total_ulasan'   => 8,
                'jarak'          => '1.5 km dari kampus',
                'luas_kamar'     => '3x3.5 m',
                'tersedia'       => false,
                'foto_utama'     => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&q=80',
                'populer'        => false,
                'foto_galeri'    => [
                    'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&q=80',
                    'https://images.unsplash.com/photo-1560448204-603b3fc33ddc?w=800&q=80',
                ],
                'fasilitas_kamar' => ['WiFi', 'Kasur', 'Lemari', 'Kipas Angin', 'Meja Belajar'],
                'fasilitas_umum'  => ['Parkir Motor', 'Dapur Bersama', 'Jemuran'],
                'ulasan'          => [
                    ['nama_pengulas' => 'Sinta R.', 'bintang' => 4, 'komentar' => 'Aman untuk perempuan, pemilik perhatian. Harga terjangkau.'],
                ],
            ],
            [
                'pemilik_key'    => 'hendra',
                'nama'           => 'Kos Premium Harmoni',
                'slug'           => 'kos-premium-harmoni',
                'alamat'         => 'Jl. Sulfat No. 8, Kec. Blimbing, Malang',
                'kota'           => 'Malang',
                'harga'          => 1500000,
                'tipe'           => 'Campur',
                'rating'         => 4.9,
                'total_ulasan'   => 41,
                'jarak'          => '0.2 km dari pusat bisnis',
                'luas_kamar'     => '5x5 m',
                'tersedia'       => true,
                'foto_utama'     => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
                'populer'        => true,
                'foto_galeri'    => [
                    'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?w=800&q=80',
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
                    'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80',
                    'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80',
                ],
                'fasilitas_kamar' => ['WiFi Super Cepat', 'AC Inverter', 'Kamar Mandi Dalam', 'Kasur King', 'Lemari 3 Pintu', 'TV Smart 32"', 'Kulkas', 'Dapur Pribadi'],
                'fasilitas_umum'  => ['Parkir Motor', 'Parkir Mobil', 'CCTV 24 Jam', 'Security', 'Laundry', 'Gym', 'Rooftop', 'Ruang Meeting'],
                'ulasan'          => [
                    ['nama_pengulas' => 'Kevin A.', 'bintang' => 5, 'komentar' => 'Premium banget! Rooftop-nya favorit buat kerja. Worth every penny.'],
                    ['nama_pengulas' => 'Lidya P.', 'bintang' => 5, 'komentar' => 'Satu-satunya kos yang bikin aku betah. AC inverter hemat listrik!'],
                    ['nama_pengulas' => 'Martin G.', 'bintang' => 5, 'komentar' => 'Security 24 jam bikin tenang. Fasilitas gym jadi bonus bagus.'],
                ],
            ],
        ];

        foreach ($daftarKos as $item) {
            $pemilik = $pemilikMap[$item['pemilik_key']];

            $kos = Kos::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'pemilik_id'   => $pemilik->id,
                    'nama'         => $item['nama'],
                    'alamat'       => $item['alamat'],
                    'kota'         => $item['kota'],
                    'harga'        => $item['harga'],
                    'tipe'         => $item['tipe'],
                    'rating'       => $item['rating'],
                    'total_ulasan' => $item['total_ulasan'],
                    'jarak'        => $item['jarak'],
                    'luas_kamar'   => $item['luas_kamar'],
                    'tersedia'     => $item['tersedia'],
                    'foto_utama'   => $item['foto_utama'],
                    'populer'      => $item['populer'],
                ]
            );

            if ($kos->wasRecentlyCreated) {
                foreach ($item['fasilitas_kamar'] as $fasilitas) {
                    FasilitasKos::create([
                        'kos_id' => $kos->id,
                        'nama'   => $fasilitas,
                        'jenis'  => 'kamar',
                    ]);
                }

                foreach ($item['fasilitas_umum'] as $fasilitas) {
                    FasilitasKos::create([
                        'kos_id' => $kos->id,
                        'nama'   => $fasilitas,
                        'jenis'  => 'umum',
                    ]);
                }

                foreach ($item['foto_galeri'] as $urutan => $path) {
                    FotoKos::create([
                        'kos_id' => $kos->id,
                        'path'   => $path,
                        'urutan' => $urutan,
                    ]);
                }

                foreach ($item['ulasan'] as $ulasan) {
                    UlasanKos::create([
                        'kos_id'        => $kos->id,
                        'nama_pengulas' => $ulasan['nama_pengulas'],
                        'bintang'       => $ulasan['bintang'],
                        'komentar'      => $ulasan['komentar'],
                    ]);
                }
            }
        }

        // Seed contoh penghuni untuk akun demo pertama (suroso@kosera.id / password123)
        $suroso = $pemilikMap['suroso'];
        if ($suroso->penghuni()->count() === 0) {
            Penghuni::create([
                'pemilik_id'   => $suroso->id,
                'nomor_kamar'  => 'A-01',
                'nama'         => 'Andi Pratama',
                'whatsapp'     => '081234567891',
                'harga'        => 750000,
                'jatuh_tempo'  => now()->addDays(15)->toDateString(),
                'status_bayar' => 'lunas',
                'tgl_masuk'    => now()->subMonths(3)->toDateString(),
            ]);

            Penghuni::create([
                'pemilik_id'   => $suroso->id,
                'nomor_kamar'  => 'A-02',
                'nama'         => 'Doni Saputra',
                'whatsapp'     => '081298765432',
                'harga'        => 750000,
                'jatuh_tempo'  => now()->subDays(5)->toDateString(),
                'status_bayar' => 'nunggak',
                'tgl_masuk'    => now()->subMonths(2)->toDateString(),
            ]);
        }
    }
}
