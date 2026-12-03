<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyFarmReviewDiary extends Model
{
    protected $table = 'b0522_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'cost_impact', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
