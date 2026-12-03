<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakeryManagerCrew extends Model
{
    protected $table = 'b0884_crew';

    protected $fillable = ['phone_no', 'hours_week', 'skill_name', 'overtime_ok', 'badge_code', 'emergency_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
