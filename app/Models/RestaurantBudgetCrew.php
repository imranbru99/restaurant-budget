<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantBudgetCrew extends Model
{
    protected $table = 'b0103_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'active_crew', 'review_on', 'badge_code', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
