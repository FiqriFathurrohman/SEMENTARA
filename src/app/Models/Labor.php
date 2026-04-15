<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Labor extends Model
{
    protected $fillable = [
        'brand',
        'unit_category',
        'unit_type',
        'job_level',
        'price_brand',
        'price_technician',
        // 'product_type', // Hapus ini jika kolomnya sudah dihapus
    ];
}