<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Capital;
use App\Models\Technician;
use Exception;
use Illuminate\Http\Request;

final class CapitalController extends Controller
{
    /**
     * Menampilkan halaman utama Modal Kerja
     */
    public function index(Request $request)
    {
        // 1. Ambil semua teknisi untuk dropdown & cards
        $technicians = Technician::all();

        // 2. Query dasar untuk Tabel Riwayat (Log Transaksi)
        $query = Capital::with('technician')->orderBy('date', 'desc');

        // --- LOGIKA FILTER ---
        if ($request->filled('technician_id')) {
            $query->where('technician_id', $request->technician_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $capitals = $query->get();

        // 3. Menghitung Ringkasan per Teknisi untuk Kartu di Atas
        $summaries = $technicians->map(function ($tech) {
            $total = Capital::where('technician_id', $tech->id)->sum('amount');
            $count = Capital::where('technician_id', $tech->id)->count();

            return (object) [
                'id' => $tech->id,
                'name' => $tech->name,
                'total' => $total,
                'count' => $count,
            ];
        });

        // 4. Hitung Total Global
        $totalGlobal = $capitals->sum('amount');

        return view('capitals.index', compact('technicians', 'capitals', 'summaries', 'totalGlobal'));
    }

    /**
     * Menyimpan data pengeluaran baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'technician_id' => 'required|exists:technicians,id',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        try {
            // Simpan ke database
            Capital::create($validated);

            return back()->with('success', 'Transaksi modal berhasil dicatat!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyimpan data: '.$e->getMessage());
        }
    }

    /**
     * Menghapus data pengeluaran
     */
    public function destroy($id)
    {
        $capital = Capital::findOrFail($id);
        $capital->delete();

        return back()->with('success', 'Data transaksi berhasil dihapus!');
    }
}
