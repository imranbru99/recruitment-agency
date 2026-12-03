<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentAgencyCash extends Model
{
    protected $table = 'b0850_cash';

    protected $fillable = ['reference_code', 'currency_code', 'due_on', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
