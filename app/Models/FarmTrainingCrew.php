<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmTrainingCrew extends Model
{
    protected $table = 'b0545_crew';

    protected $fillable = ['crew_name', 'shift_name', 'active_crew', 'review_on', 'crew_note', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
