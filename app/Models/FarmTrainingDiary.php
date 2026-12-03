<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmTrainingDiary extends Model
{
    protected $table = 'b0545_diary';

    protected $fillable = ['entry_title', 'owner_name', 'follow_up_on', 'closed_flag', 'severity', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
