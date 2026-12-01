<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TntCase extends Model
{
    protected $fillable = [
        'case_no',
        'hologram_no',
        'dispatch_id',
        'financial_year',
        'brand_name',
        'label_name',
        'unit_name',
        'batch_no',
        'mfg_date',
        'bottles',
        'status',
        'case_date',
    ];
}
