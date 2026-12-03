<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmTrainingRecord extends Model
{
    protected $table = 'b0545_record';

    protected $fillable = ['field_code', 'crop_name', 'field_note', 'owner_name', 'window_start', 'external_ref'];

    protected $casts = ['window_start' => 'datetime'];
}
