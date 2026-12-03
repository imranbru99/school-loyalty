<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolLoyaltyRecord extends Model
{
    protected $table = 'b0397_record';

    protected $fillable = ['member_code', 'points_balance', 'joined_on', 'reward_ready', 'window_end', 'source_name'];

    protected $casts = ['joined_on' => 'date', 'reward_ready' => 'boolean', 'window_end' => 'datetime'];
}
