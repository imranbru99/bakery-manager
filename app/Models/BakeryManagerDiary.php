<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakeryManagerDiary extends Model
{
    protected $table = 'b0884_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'cost_impact', 'next_step', 'follow_up_on', 'closed_flag'];

    protected $casts = ['cost_impact' => 'decimal:2', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
