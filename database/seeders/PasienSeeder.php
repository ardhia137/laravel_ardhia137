<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pasien;
use App\Models\RumahSakit;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rumahSakitIds = RumahSakit::pluck('id')->toArray();

        $pasiens = [
            [
                'nama_pasien' => 'Ahmad Rizki',
                'alamat' => 'Jl. Merdeka No.123, Surabaya',
                'no_telpon' => '081234567890',
                'rumah_sakit_id' => $rumahSakitIds[0] ?? 1
            ],
            [
                'nama_pasien' => 'Siti Nurhaliza',
                'alamat' => 'Jl. Sudirman No.456, Jakarta',
                'no_telpon' => '081234567891',
                'rumah_sakit_id' => $rumahSakitIds[1] ?? 2
            ],
            [
                'nama_pasien' => 'Budi Santoso',
                'alamat' => 'Jl. Braga No.789, Bandung',
                'no_telpon' => '081234567892',
                'rumah_sakit_id' => $rumahSakitIds[2] ?? 3
            ],
            [
                'nama_pasien' => 'Dewi Sartika',
                'alamat' => 'Jl. Malioboro No.101, Yogyakarta',
                'no_telpon' => '081234567893',
                'rumah_sakit_id' => $rumahSakitIds[3] ?? 4
            ],
            [
                'nama_pasien' => 'Eko Prasetyo',
                'alamat' => 'Jl. Pandanaran No.202, Semarang',
                'no_telpon' => '081234567894',
                'rumah_sakit_id' => $rumahSakitIds[4] ?? 5
            ],
            [
                'nama_pasien' => 'Fatimah Zahra',
                'alamat' => 'Jl. Diponegoro No.303, Surabaya',
                'no_telpon' => '081234567895',
                'rumah_sakit_id' => $rumahSakitIds[0] ?? 1
            ],
            [
                'nama_pasien' => 'Gunawan Wijaya',
                'alamat' => 'Jl. Thamrin No.404, Jakarta',
                'no_telpon' => '081234567896',
                'rumah_sakit_id' => $rumahSakitIds[1] ?? 2
            ],
            [
                'nama_pasien' => 'Indira Sari',
                'alamat' => 'Jl. Asia Afrika No.505, Bandung',
                'no_telpon' => '081234567897',
                'rumah_sakit_id' => $rumahSakitIds[2] ?? 3
            ]
        ];

        foreach ($pasiens as $pasien) {
            Pasien::create($pasien);
        }
    }
}
