<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolLoyaltyParty extends Model
{
    protected $table = 'b0397_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'learner_note', 'city_name', 'sequence_no'];

    protected $casts = [];
}
