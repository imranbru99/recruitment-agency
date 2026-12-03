<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentAgencySupply extends Model
{
    protected $table = 'b0850_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'tax_number', 'pack_qty', 'next_delivery', 'contract_until'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
