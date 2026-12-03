<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakeryManagerRecord extends Model
{
    protected $table = 'b0884_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'reference_code', 'opened_on', 'location_name'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'opened_on' => 'date'];
}
