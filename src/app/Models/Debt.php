<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class Debt extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan input ke database
    protected $fillable = [
        'technician_id',
        'amount',
        'type',
        'date',
        'note',
    ];

    // Relasi ke teknisi (agar bisa menampilkan nama teknisi di tabel)
    public function technician()
    {
        return $this->belongsTo(Technician::class);
    }
}
