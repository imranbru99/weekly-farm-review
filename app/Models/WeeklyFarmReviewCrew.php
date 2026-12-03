<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyFarmReviewCrew extends Model
{
    protected $table = 'b0522_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'hired_on', 'station_name', 'crew_note'];

    protected $casts = ['hired_on' => 'date'];
}
