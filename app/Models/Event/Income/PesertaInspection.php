<?php

namespace App\Models\Event\Income;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Event\Income\FileInspection;

class PesertaInspection extends Model
{
    use HasFactory;

    protected $table = "peserta_inspection";

    protected $fillable = [
        'user_id',
        'pembayaran_id',
        'file_id',
        'nama_tim',
        'nama_lengkap',
        'peserta_wa',
        'judul',
        'subtema',
        'asal_sekolah',
        'link_drive',
        'email',
    ];

    public function file() {
        return $this->belongsTo(FileInspection::class);;
    }
    
    public function user() {
        return $this->belongsTo(User::class);
    }
    
    public function pembayaran() {
        return $this->belongsTo(FileInspection::class);;
    }
}
