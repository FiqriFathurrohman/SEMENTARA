<?php

declare(strict_types=1);

namespace App\Http\Controllers; // Pastikan namespace benar jika dipindah, biasanya App\Models

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

final class Technician extends Model
{
    use HasFactory;

    protected $fillable = [
        'technician_code',
        'name',
        'email',
        'phone',
        'specialty',
        'bank_account',
    ];

    /**
     * Relasi ke data Hutang
     */
    public function debts()
    {
        return $this->hasMany(Debt::class);
    }

    /**
     * Relasi ke data Modal (Operational Capital)
     */
    public function capitals()
    {
        return $this->hasMany(Capital::class);
    }

    /**
     * Relasi ke data Jobs (Pengerjaan)
     * Menggunakan 'technician' (nama) sebagai foreign key jika di tabel jobs
     * Anda menyimpan nama teknisi, bukan ID.
     */
    public function jobs()
    {
        return $this->hasMany(Job::class, 'technician', 'name');
    }
}
