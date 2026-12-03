<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyControlPanelCrew extends Model
{
    protected $table = 'b0666_crew';

    protected $fillable = ['role_title', 'shift_name', 'skill_name', 'review_on', 'crew_note', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
