<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerEducationCrew extends Model
{
    protected $table = 'b0353_crew';

    protected $fillable = ['phone_no', 'hired_on', 'skill_name', 'review_on', 'overtime_ok', 'hourly_rate'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
