<?php

namespace App\Models\Event\Instraining;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaTraining extends Model
{
    use HasFactory;

    protected $table = "peserta_training";

    protected $fillable = [
        'user_id',
        "tipe_peserta",
        "nama_lengkap",
        "peserta_wa",
        "asal_sekolah",
        "nama_pendamping",
        "pendamping_wa",
        "link_drive",
    ];
}
