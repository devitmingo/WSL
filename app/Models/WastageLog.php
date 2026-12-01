<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WastageLog extends Model
{
    protected $fillable = [
        'log_code',
        'wastage_date',
        'roll_no',
        'series_from',
        'series_to',
        'qty',
        'reason',
        'production_line',
        'operator_name',
    ];
}
