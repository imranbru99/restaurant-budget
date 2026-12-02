<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantBudgetCash extends Model
{
    protected $table = 'b0103_cash';

    protected $fillable = ['money_title', 'due_on', 'tax_amount', 'receipt_sent', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
