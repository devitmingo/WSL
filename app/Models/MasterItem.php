<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterItem extends Model
{
    protected $fillable = [
        'supplier_id',
        'supplier_name',
        'supplier_reg_no',
        'brand_id',
        'brand_name',
        'label_id',
        'label_name',
        'label_code',
        'unit_id',
        'unit_name',
        'unit_order',
        'no_of_bottles',
        'financial_year',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
