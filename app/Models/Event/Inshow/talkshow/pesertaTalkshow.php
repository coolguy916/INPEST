<?php

namespace App\Models\event\inshow\talkshow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\BuktiPembayaran;
use App\Models\Event\Inshow\talkshow\kuotaTalkshow;


class pesertaTalkshow extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel's naming convention)
    protected $table = 'talkshow_non_undangan';

    // Fillable fields
    protected $fillable = [
        'name',
        'user_id',
        'kuota_id',
        'pembayaran_id',
        'nomor_wa',
        'bundle_tier',
        'status_hadir',
        'asal_instansi',
        'link_gd',
    ];
    
   
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function kuota()
    {
        return $this->belongsTo(KuotaTalkshow::class, 'kuota_id');
    }
    public function pembayaran()
    {
        return $this->belongsTo(BuktiPembayaran::class, 'pembayaran_id');
    }
}
