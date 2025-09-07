<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuIdentitasPeserta extends Model
{
    use HasFactory;

    protected $table = "kartu_identitas_peserta";

    protected $fillable = [
        'path'
    ];
}