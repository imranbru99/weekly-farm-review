<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyFarmReviewCash extends Model
{
    protected $table = 'b0522_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'paid_amount', 'money_state', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
