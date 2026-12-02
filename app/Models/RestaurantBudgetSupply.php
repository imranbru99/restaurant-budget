<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantBudgetSupply extends Model
{
    protected $table = 'b0103_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'preferred', 'min_order', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
