<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event\Inshow\KuotaInvisday;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KuotaInvisdays extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tanggal = [
            "26 Oktober 2024",
            "27 Oktober 2024",
            "16 November 2024",
            "17 November 2024",
        ];

        foreach ($tanggal as $key => $value) {
            KuotaInvisday::create([
                'tanggal' => $value,  // Kode unik 8 karakter
                'kuota' => 80,
                'status' => 'aktif',
                'tipe' => 'umum',
            ]);
        }
    }
}
