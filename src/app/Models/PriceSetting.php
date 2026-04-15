<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class PriceSetting extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal.
     * Harus sesuai dengan kolom yang ada di migration price_settings.
     */
    protected $fillable = [
        'brand',
        'job_level',
        'warranty_type',
        'price_buyer',
        'price_boss',
    ];
}
