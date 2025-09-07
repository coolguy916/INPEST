<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KodeUndangan extends Model
{
    use HasFactory;

    protected $table = "kode_undangan";

    protected $fillable = [
        "user_id",
        "unique_code",
        "is_used",
        "used_at",
        "invitation_date",
    ];
}
