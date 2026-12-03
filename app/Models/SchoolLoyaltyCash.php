<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolLoyaltyCash extends Model
{
    protected $table = 'b0397_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'late_fee', 'due_on', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'due_on' => 'date'];
}
