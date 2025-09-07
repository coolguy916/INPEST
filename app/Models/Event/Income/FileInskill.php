<?php

namespace App\Models\Event\Income;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//nama class-nya tadi salah
class FileInskill extends Model
{
    use HasFactory;

    //sama ini juga tadi salah juga sebelumnya "file_inspection"
    protected $table = 'file_inskill';

    protected $fillable = [
        'ppt_inovasi',
        'surat_komitmen',
        'full_paper',
        'poster',
    ];
}
