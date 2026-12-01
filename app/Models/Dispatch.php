<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    protected $fillable = [
        'dispatch_id',
        'dispatch_date',
        'detail_id',
        'permit_no',
        'depot',
        'brand_name',
        'label_name',
        'unit_name',
        'financial_year',
        'dispatch_qty',
        'scanned_qty',
        'status',
        'transmission',
        'raw_payload',
    ];
}
