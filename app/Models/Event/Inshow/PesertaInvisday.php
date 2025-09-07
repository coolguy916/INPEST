<?php

namespace App\Models\Event\Inshow;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaInvisday extends Model
{
    use HasFactory;

    protected $table = "peserta_invisday";

    protected $fillable = [
        'user_id',
        'kuota_id',
        'pembayaran_id',
        'tipe_peserta',
        'nama_lengkap',
        'peserta_wa',
        'nama_pendamping',
        'pendamping_wa',
        'asal_sekolah',
        'link_drive',
    ];
}
