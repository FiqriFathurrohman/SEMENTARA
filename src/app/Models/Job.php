<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'jobId', 
        'customer', 
        'technician', 
        'brand', 
        'unit_category', 
        'pengerjaan', 
        'status', 
        'price_brand',      // Tambahkan ini
        'price_technician', // Tambahkan ini
        'transport', 
        'part_profit', 
        'date_input', 
        'warranty_status', 
        'is_complain'
    ];

    protected $casts = [
        'date_input' => 'date:Y-m-d',
        'price_brand' => 'integer',
        'price_technician' => 'integer',
        'transport' => 'integer',
        'part_profit' => 'integer',
    ];
}