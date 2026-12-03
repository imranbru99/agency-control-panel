<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyControlPanelCash extends Model
{
    protected $table = 'b0666_cash';

    protected $fillable = ['payer_name', 'issued_on', 'paid_amount', 'reference_code', 'chase_on', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
