<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Job;
use App\Models\Labor;
use App\Models\Technician;

final class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard.
     * Mengambil semua data yang dibutuhkan oleh Alpine.js di View.
     */
    public function index() {
    $jobs = Job::latest()->get();
    $brands = Brand::all();
    $technicians = Technician::all();
    
    // Pastikan baris ini ada agar data katalog terambil
    $labors = Labor::all(); 

    return view('dashboard', compact('jobs', 'brands', 'technicians', 'labors'));
}

    /**
     * Note: Fungsi Store dan Destroy sengaja tidak diletakkan di sini
     * agar aplikasi mengikuti prinsip Single Responsibility.
     * Proses olah data Job sudah ditangani oleh JobController.
     */
}
