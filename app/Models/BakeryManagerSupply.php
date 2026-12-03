<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakeryManagerSupply extends Model
{
    protected $table = 'b0884_supply';

    protected $fillable = ['warehouse_name', 'currency_code', 'last_cost', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
