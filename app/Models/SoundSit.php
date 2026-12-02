<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoundSit extends Model
{
    protected $table = 'sound_sits';

    protected $fillable = ['piece_name', 'instrument', 'played_on', 'minutes', 'silence_after', 'player', 'note'];

    protected $casts = ['played_on' => 'date', 'silence_after' => 'boolean'];
}
