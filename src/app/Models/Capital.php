<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Capital extends Model
{
    // app/Models/Capital.php
    protected $fillable = ['technician_id', 'category', 'note', 'amount', 'date'];

    public function technician()
    {
        return $this->belongsTo(Technician::class);
    }
}
