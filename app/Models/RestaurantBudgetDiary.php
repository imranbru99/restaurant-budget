<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantBudgetDiary extends Model
{
    protected $table = 'b0103_diary';

    protected $fillable = ['entry_title', 'location_name', 'closed_flag', 'witness_name', 'cost_impact', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
