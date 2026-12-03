<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyControlPanelParty extends Model
{
    protected $table = 'b0666_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'channel_name', 'location_name', 'money_amount'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
