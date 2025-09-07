<?php

namespace App\Models\event\inshow\talkshow;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class kodeUndanganTalkshow extends Model
{
    protected $table = 'talkshow_kode_undangan';

    // Fillable fields
    protected $fillable = [
        'user_id',
        'unique_code',
        'is_used',
        'used_at',
        'invitation_date',
    ];

    /**
     * Get the user associated with the invitation code.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
