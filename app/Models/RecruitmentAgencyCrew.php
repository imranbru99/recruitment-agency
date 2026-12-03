<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentAgencyCrew extends Model
{
    protected $table = 'b0850_crew';

    protected $fillable = ['badge_code', 'emergency_name', 'hourly_rate', 'hired_on', 'review_on', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
