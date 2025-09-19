<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RumahSakit;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rumahSakits = [
            [
                'nama_rumah_sakit' => 'RSUD Dr. Soetomo',
                'alamat' => 'Jl. Mayjen Prof. Dr. Moestopo No.6-8, Surabaya',
                'email' => 'info@rsuddrsoetomo.surabaya.go.id',
                'telepon' => '(031) 5501078'
            ],
            [
                'nama_rumah_sakit' => 'RS Dr. Cipto Mangunkusumo',
                'alamat' => 'Jl. Diponegoro No.71, Jakarta Pusat',
                'email' => 'info@rscm.co.id',
                'telepon' => '(021) 31900001'
            ],
            [
                'nama_rumah_sakit' => 'RS Dr. Hasan Sadikin',
                'alamat' => 'Jl. Pasteur No.38, Bandung',
                'email' => 'info@rshs.or.id',
                'telepon' => '(022) 2034953'
            ],
            [
                'nama_rumah_sakit' => 'RS Dr. Sardjito',
                'alamat' => 'Jl. Kesehatan No.1, Yogyakarta',
                'email' => 'info@sardjito.co.id',
                'telepon' => '(0274) 587333'
            ],
            [
                'nama_rumah_sakit' => 'RS Dr. Kariadi',
                'alamat' => 'Jl. Dr. Sutomo No.16, Semarang',
                'email' => 'info@rskariadi.co.id',
                'telepon' => '(024) 8413476'
            ]
        ];

        foreach ($rumahSakits as $rumahSakit) {
            RumahSakit::create($rumahSakit);
        }
    }
}
