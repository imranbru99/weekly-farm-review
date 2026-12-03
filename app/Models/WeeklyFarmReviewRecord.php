<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyFarmReviewRecord extends Model
{
    protected $table = 'b0522_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'window_start', 'tax_amount', 'renewal_on'];

    protected $casts = ['irrigated' => 'boolean', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
