<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecitationPlay extends Model
{
    protected $table = 'recitation_plays';

    protected $fillable = ['reciter_name', 'surah_name', 'riwayah', 'heard_on', 'paused_minute', 'finished', 'remark'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean'];
}
