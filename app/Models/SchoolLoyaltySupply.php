<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolLoyaltySupply extends Model
{
    protected $table = 'b0397_supply';

    protected $fillable = ['contact_name', 'warehouse_name', 'supply_note', 'currency_code', 'last_cost', 'lead_days'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
