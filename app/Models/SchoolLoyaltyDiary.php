<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolLoyaltyDiary extends Model
{
    protected $table = 'b0397_diary';

    protected $fillable = ['location_name', 'closed_flag', 'witness_name', 'attachment_ref', 'minutes_spent', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean'];
}
