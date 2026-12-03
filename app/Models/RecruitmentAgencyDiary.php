<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentAgencyDiary extends Model
{
    protected $table = 'b0850_diary';

    protected $fillable = ['owner_name', 'attachment_ref', 'minutes_spent', 'cost_impact', 'next_step', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
