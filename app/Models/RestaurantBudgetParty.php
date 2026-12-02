<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantBudgetParty extends Model
{
    protected $table = 'b0103_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'phone_no', 'channel_name'];

    protected $casts = [];
}
