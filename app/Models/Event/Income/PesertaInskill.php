<?php

namespace App\Models\Event\Income;

use App\Models\BuktiPembayaran;
use Illuminate\Database\Eloquent\Model;
use App\Models\Event\Income\FileInskill;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PesertaInskill extends Model
{
    use HasFactory;

    protected $table = "peserta_inskill";

    protected $fillable = [
        'user_id',
        'ktp_ketua_id',
        'ktp_anggota_id',
        'pembayaran_id',
        'nama_tim',
        'subtema',
        'nama_lengkap',
        'peserta_wa',
        'asal_sekolah',
        'link_drive',
        'file_id',
    ];

    public function file() {
        return $this->belongsTo(FileInskill::class);;
    }

    public function pembayaran() {
        return $this->belongsTo(BuktiPembayaran::class);;
    }
}
