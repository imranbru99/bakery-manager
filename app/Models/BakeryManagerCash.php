<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakeryManagerCash extends Model
{
    protected $table = 'b0884_cash';

    protected $fillable = ['reference_code', 'chase_on', 'currency_code', 'money_note', 'net_amount', 'tax_amount'];

    protected $casts = ['chase_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
