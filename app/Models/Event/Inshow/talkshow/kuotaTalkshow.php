<?php

namespace App\Models\event\inshow\talkshow;

use Illuminate\Database\Eloquent\Model;

class kuotaTalkshow extends Model
{
    protected $table = "talkshow_kuota";

    protected $fillable = [
        "tipe",
        "tanggal",
        "status",
        "kuota",
    ];
}
