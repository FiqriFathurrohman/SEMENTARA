<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Technician;
use Illuminate\Http\Request;

final class DebtController extends Controller
{
    public function index()
    {
        $technicians = Technician::all();
        // Mengambil data untuk tabel riwayat
        $debts = Debt::with('technician')->orderBy('date', 'desc')->get();

        // Menghitung ringkasan per teknisi untuk kartu di atas
        $summaries = $technicians->map(function ($tech) {
            $pinjam = Debt::where('technician_id', $tech->id)->where('type', 'PINJAM')->sum('amount');
            $bayar = Debt::where('technician_id', $tech->id)->where('type', 'BAYAR')->sum('amount');

            return (object) [
                'id' => $tech->id,
                'name' => $tech->name,
                'pinjam' => $pinjam,
                'bayar' => $bayar,
                'sisa' => $pinjam - $bayar,
            ];
        });

        return view('technicians.hutang', compact('technicians', 'debts', 'summaries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'technician_id' => 'required|exists:technicians,id',
            'amount' => 'required|numeric',
            'type' => 'required|in:PINJAM,BAYAR',
            'date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        // Hanya data yang lolos validasi yang disimpan
        Debt::create($validated);

        return back()->with('success', 'Data berhasil disimpan');
    }

    public function destroy(Debt $debt)
    {
        $debt->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}
