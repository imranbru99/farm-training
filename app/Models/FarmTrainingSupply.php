<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmTrainingSupply extends Model
{
    protected $table = 'b0545_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'last_cost', 'next_delivery', 'preferred', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
