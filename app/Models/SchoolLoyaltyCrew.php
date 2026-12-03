<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolLoyaltyCrew extends Model
{
    protected $table = 'b0397_crew';

    protected $fillable = ['phone_no', 'hired_on', 'hours_week', 'station_name', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
