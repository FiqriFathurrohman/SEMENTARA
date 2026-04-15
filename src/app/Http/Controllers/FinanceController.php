<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Capital;

final class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));

        // Ambil data jobs yang statusnya DONE atau EXCHANGE
        $doneJobs = DB::table('jobs')
            ->whereBetween('date_input', [$startDate, $endDate])
            ->whereIn(DB::raw('UPPER(TRIM(status))'), ['DONE', 'EXCHANGE'])
            ->get();

        $totalBoss = 0;
        $totalTeknisi = 0;
        $totalTransport = 0;
        $revenueWarranty = 0;
        $revenueOutWarranty = 0;
        $unmatched = [];

        foreach ($doneJobs as $job) {
            $brand = trim((string)($job->brand ?? ''));
            $category = trim((string)($job->unit_category ?? ''));
            $type = trim((string)($job->product_type ?? ''));
            
            // Ambil teks garansi dari database
            $garansiStatus = strtolower(trim((string)($job->is_garansi ?? '')));

            // Cari harga di tabel labors
            $price = DB::table('labors')
                ->where(DB::raw('LOWER(TRIM(brand))'), '=', strtolower($brand))
                ->where(DB::raw('LOWER(TRIM(unit_category))'), '=', strtolower($category))
                ->first();
            
            if ($price) {
                // Paksa konversi ke angka biar tidak salah hitung
                $hargaUntukBoss = (float)$price->price_boss;
                $hargaUntukTeknisi = (float)$price->price_buyer;

                $totalBoss += $hargaUntukBoss;
                $totalTeknisi += $hargaUntukTeknisi;

                // LOGIKA PEMISAHAN (Sangat fleksibel untuk kata 'warranty')
                if (str_contains($garansiStatus, 'war') || $garansiStatus === '1') {
                    $revenueWarranty += $hargaUntukBoss;
                } else {
                    $revenueOutWarranty += $hargaUntukBoss;
                }
            } else {
                if($brand !== '') {
                    $unmatched[] = "$brand - $category";
                }
            }
            $totalTransport += (float)($job->transport ?? 0);
        }

        $finance = (object)[
            'total_boss' => $totalBoss,
            'total_teknisi' => $totalTeknisi,
            'total_transport' => $totalTransport,
            'revenue_warranty' => $revenueWarranty,
            'revenue_out_warranty' => $revenueOutWarranty,
            'unmatched' => array_unique($unmatched)
        ];

        // Data pendukung lainnya
        $totalModal = Capital::whereBetween('date', [$startDate, $endDate])->sum('amount') ?? 0;
        $totalPiutang = DB::table('debts')->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])->sum('amount') ?? 0;
        $statusCounts = DB::table('jobs')->whereBetween('date_input', [$startDate, $endDate])->select(DB::raw('UPPER(TRIM(status)) as name'), DB::raw('count(*) as total'))->groupBy('name')->pluck('total', 'name')->toArray();
        $chartData = DB::table('jobs')->whereBetween('date_input', [$startDate, $endDate])->whereIn(DB::raw('UPPER(TRIM(status))'), ['DONE', 'EXCHANGE'])->select(DB::raw('DATE(date_input) as date'), DB::raw('count(*) as count'))->groupBy('date')->orderBy('date', 'ASC')->get();

        return view('finance', compact('startDate', 'endDate', 'finance', 'totalModal', 'totalPiutang', 'statusCounts', 'chartData'));
    }
}