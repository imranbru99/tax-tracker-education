<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerEducationParty extends Model
{
    protected $table = 'b0353_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'since_on', 'window_start'];

    protected $casts = ['enrolled_on' => 'date', 'since_on' => 'date', 'window_start' => 'datetime'];
}
