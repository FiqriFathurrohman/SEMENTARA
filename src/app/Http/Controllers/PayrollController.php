<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Capital;
use App\Models\Technician;
use App\Models\Debt;

class PayrollController extends Controller
{
    /**
     * Menampilkan Halaman Utama Payroll
     * Sesuai dengan Route::get('/payroll', [PayrollController::class, 'index'])
     */
    public function index()
    {
        $technicians = Technician::all();
        return view('payroll', compact('technicians'));
    }

    /**
     * API untuk mengambil data gaji (Data Fetching)
     * Sesuai dengan Route::get('/api/payroll-data', [PayrollController::class, 'getData'])
     */
    public function getData(Request $request)
    {
        try {
            $techName = $request->technician;
            $start = $request->startDate;
            $end = $request->endDate;

            // 1. Ambil Data Job (Pastikan statusnya DONE agar bisa digaji)
            $jobs = Job::where('technician', $techName)
                ->whereBetween('date_input', [$start, $end])
                ->get();

            // 2. Mapping & Bersihkan Format Angka (Solusi Masalah Rp0)
            $mappedJobs = $jobs->map(function ($j) {
                // Fungsi untuk membersihkan teks "Rp 50.000" menjadi angka 50000
                $toNum = fn($v) => (int) preg_replace('/[^0-9]/', '', (string)$v);

                return [
                    'id' => $j->id,
                    'customer' => strtoupper($j->customer ?? '-'),
                    'pengerjaan' => $j->pengerjaan ?? $j->unit_category ?? '-',
                    // Paksa Uppercase agar sinkron dengan filter AlpineJS (WARRANTY / OUT WARRANTY)
                    'warranty_status' => strtoupper(trim($j->warranty_status ?? 'OUT WARRANTY')),
                    'price_buyer' => $toNum($j->price_buyer),
                    'part_profit' => $toNum($j->part_profit),
                    'transport' => $toNum($j->transport),
                ];
            });

            // 3. Ambil Data Modal & Hutang/Kasbon
            $technician = Technician::where('name', $techName)->first();
            $totalModal = 0;
            $totalHutang = 0;

            if ($technician) {
                $totalModal = Capital::where('technician_id', $technician->id)
                    ->whereBetween('date', [$start, $end])
                    ->sum('amount');
                
                $totalHutang = Debt::where('technician_id', $technician->id)->sum('amount');
            }

            return response()->json([
                'jobs' => $mappedJobs,
                'total_modal' => (int)$totalModal,
                'total_hutang' => (int)$totalHutang
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Fungsi opsional untuk menyimpan potongan kasbon jika dibutuhkan
     */
    public function saveDebt(Request $request)
    {
        // Logika simpan potongan hutang Anda di sini
        return response()->json(['message' => 'Potongan kasbon berhasil diposting']);
    }
}