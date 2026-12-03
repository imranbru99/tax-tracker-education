<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerEducationSupply extends Model
{
    protected $table = 'b0353_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'supply_note', 'pack_qty', 'last_cost', 'preferred'];

    protected $casts = ['quality_ok' => 'boolean', 'last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
