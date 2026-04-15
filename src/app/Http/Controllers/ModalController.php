<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Capital;
use App\Models\Technician;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ModalController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil semua teknisi
        $technicians = Technician::all();

        // 2. Ringkasan Modal per Teknisi (Gunakan Query Builder agar lebih cepat dari .map Eloquent)
        $summaries = DB::table('capitals')
            ->join('technicians', 'capitals.technician_id', '=', 'technicians.id')
            ->select(
                'technicians.id',
                'technicians.name',
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('technicians.id', 'technicians.name')
            ->get();

        // 3. Log Aktivitas Terbaru (Batasi misal 50 data terakhir agar halaman tidak berat)
        $capitals = Capital::with('technician')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();

        // 4. Total Saldo Global
        $totalGlobal = Capital::sum('amount');

        return view('modal', compact('technicians', 'capitals', 'totalGlobal', 'summaries'));
    }

    public function store(Request $request)
    {
        try {
            // Validasi lebih ketat untuk keamanan data
            $validated = $request->validate([
                'technician_id' => 'required|exists:technicians,id',
                'category' => 'required|string|max:50',
                'amount' => 'required|numeric|min:0',
                'date' => 'required|date',
                'note' => 'nullable|string|max:255',
            ]);

            // Gunakan data yang sudah divalidasi
            Capital::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data modal berhasil masuk!',
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: '.$e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Capital $capital)
    {
        try {
            $capital->delete();

            return response()->json(['success' => true]);
        } catch (Exception $e) {
            return response()->json(['success' => false], 500);
        }
    }
}
