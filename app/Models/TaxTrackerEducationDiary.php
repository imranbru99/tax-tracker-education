<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerEducationDiary extends Model
{
    protected $table = 'b0353_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'closed_flag', 'entry_body', 'attachment_ref', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
