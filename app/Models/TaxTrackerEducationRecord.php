<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerEducationRecord extends Model
{
    protected $table = 'b0353_record';

    protected $fillable = ['student_code', 'course_name', 'fee_balance', 'window_start', 'tax_amount', 'approved_flag'];

    protected $casts = ['fee_balance' => 'decimal:2', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
