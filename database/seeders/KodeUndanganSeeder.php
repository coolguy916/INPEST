<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\KodeUndangan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KodeUndanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $tanggal = [
        //     "26 Oktober 2024",
        //     "26 Oktober 2024",
        //     "27 Oktober 2024",
        //     "27 Oktober 2024",
        //     "2 Oktober 2024",
        //     "2 Oktober 2024",
        //     "3 Oktober 2024",
        //     "3 Oktober 2024"
        // ];

        // foreach ($tanggal as $key => $value) {
        //     KodeUndangan::create([
        //         'unique_code' => Str::random(12),  // Kode unik 8 karakter
        //         'user_id' => null,
        //         'invitation_date' => $value,
        //         'is_used' => false
        //     ]);
        // }
    }
}
