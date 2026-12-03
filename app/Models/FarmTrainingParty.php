<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmTrainingParty extends Model
{
    protected $table = 'b0545_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'opened_on', 'handler_name', 'sequence_no'];

    protected $casts = ['opened_on' => 'date'];
}
