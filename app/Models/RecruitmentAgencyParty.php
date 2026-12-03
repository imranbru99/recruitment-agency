<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentAgencyParty extends Model
{
    protected $table = 'b0850_party';

    protected $fillable = ['account_name', 'contact_name', 'money_amount', 'tax_amount', 'balance_due', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
