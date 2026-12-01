<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrinterJob extends Model
{
    protected $fillable = [
        'job_code',
        'barcode_text',
        'label_title',
        'copies',
        'page_size',
        'status',
    ];
}
