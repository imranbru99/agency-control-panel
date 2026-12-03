<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyControlPanelSupply extends Model
{
    protected $table = 'b0666_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'preferred', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
