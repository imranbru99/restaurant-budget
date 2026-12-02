<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantBudgetRecord extends Model
{
    protected $table = 'b0103_record';

    protected $fillable = ['budget_name', 'period_label', 'planned_amt', 'budget_note', 'table_code', 'sequence_no'];

    protected $casts = ['planned_amt' => 'decimal:2'];
}
