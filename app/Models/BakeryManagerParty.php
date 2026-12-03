<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakeryManagerParty extends Model
{
    protected $table = 'b0884_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'open_balance', 'money_amount', 'approved_flag'];

    protected $casts = ['open_balance' => 'decimal:2', 'money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
