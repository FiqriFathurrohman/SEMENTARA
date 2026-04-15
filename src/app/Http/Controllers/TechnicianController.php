<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Technician;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Log;

 // Penting untuk kirim data ke API

final class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = Technician::orderBy('created_at', 'desc')->get();

        return view('technicians.index', compact('technicians'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'technician_code' => 'required|unique:technicians,technician_code',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:technicians,email',
            'phone' => 'required', // Format harus 62xxx
            'specialty' => 'nullable|string',
            'bank_account' => 'nullable|string',
        ]);

        // 2. Simpan ke Database
        $tech = Technician::create($validated);

        // 3. KIRIM WA OTOMATIS (Background Process)
        $this->kirimPesanKeFonnte($tech);

        return redirect()->back()->with('success', 'Teknisi berhasil didaftarkan & WA otomatis terkirim!');
    }

    public function destroy($id)
    {
        $tech = Technician::findOrFail($id);
        $tech->delete();

        return redirect()->back()->with('success', 'Data teknisi telah dihapus.');
    }

    private function kirimPesanKeFonnte($tech)
    {
        $token = 'HNjajUuAEtjNcKKf4Zzy'; // Token Anda
        $pesan = "Halo *{$tech->name}*,\n\nSelamat! Anda telah terdaftar sebagai Teknisi di *FizaCore Systems*.\n\n*DATA ANDA:*\n- Kode: {$tech->technician_code}\n- Spesialisasi: {$tech->specialty}\n\nPesan ini dikirim otomatis oleh sistem. Tidak perlu dibalas.";

        try {
            // Mengirim request ke server Fonnte tanpa melibatkan browser user
            Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->post('https://api.fonnte.com/send', [
                'target' => $tech->phone,
                'message' => $pesan,
                'countryCode' => '62',
            ]);
        } catch (Exception $e) {
            // Jika internet server bermasalah, aplikasi tidak akan crash
            Log::error('Gagal kirim WA: '.$e->getMessage());
        }
    }
}
