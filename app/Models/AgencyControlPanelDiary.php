<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyControlPanelDiary extends Model
{
    protected $table = 'b0666_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'severity', 'witness_name', 'diary_note', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date'];
}
