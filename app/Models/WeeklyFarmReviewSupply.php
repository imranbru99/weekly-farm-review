<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyFarmReviewSupply extends Model
{
    protected $table = 'b0522_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
