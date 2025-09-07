<?php

namespace App\Models\Event\Income;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileInspection extends Model
{
    use HasFactory;

    
    protected $table = 'file_inspection';

    protected $fillable = [
        'file_abstrak',
        'surat_komitmen',
        'full_paper',
        'pembayaran',
    ];
}
