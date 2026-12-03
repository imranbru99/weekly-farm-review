<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyFarmReviewParty extends Model
{
    protected $table = 'b0522_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'reference_code', 'opened_on', 'money_amount'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2'];
}
