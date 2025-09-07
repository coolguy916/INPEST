<?php

namespace App\Models\Event\Inshow;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KuotaInvisday extends Model
{
    use HasFactory;

    protected $table = "kuota_invisdays";

    protected $fillable = [
        "tipe",
        "tanggal",
        "status",
        "kuota",
    ];
}
