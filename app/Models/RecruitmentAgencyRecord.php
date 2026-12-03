<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentAgencyRecord extends Model
{
    protected $table = 'b0850_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'due_on', 'finished', 'tax_amount'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'due_on' => 'date', 'finished' => 'boolean', 'tax_amount' => 'decimal:2'];
}
