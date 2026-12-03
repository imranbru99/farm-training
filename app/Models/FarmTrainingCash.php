<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmTrainingCash extends Model
{
    protected $table = 'b0545_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'currency_code', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
