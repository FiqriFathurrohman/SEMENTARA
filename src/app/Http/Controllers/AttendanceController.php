<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Technician;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // Filter Tanggal (Default hari ini)
        $from = $request->get('from', date('Y-m-d'));
        $to = $request->get('to', date('Y-m-d'));

        $attendances = Attendance::with('technician')
            ->whereBetween('check_in', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ])
            ->orderBy('check_in', 'desc')
            ->get();

        $technicians = Technician::all();

        return view('absensi', compact('attendances', 'technicians', 'from', 'to'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'technician_id' => 'required|exists:technicians,id',
            'status' => 'required|in:HADIR,IZIN',
            'photo' => 'nullable|string', // Base64 dari Webcam
        ]);

        $photoPath = null; // Default null (Aman karena sudah migrate nullable)

        // Hanya proses foto jika status HADIR
        if ($request->status === 'HADIR' && $request->filled('photo')) {
            try {
                $imageData = $request->photo;
                $imageName = 'absensi/'.Str::random(25).'.jpg';

                // Decode Base64
                $image = str_replace('data:image/jpeg;base64,', '', $imageData);
                $image = str_replace(' ', '+', $image);

                Storage::disk('public')->put($imageName, base64_decode($image));
                $photoPath = $imageName;
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Gagal memproses foto!');
            }
        }

        // Simpan ke DB
        Attendance::create([
            'technician_id' => $request->technician_id,
            'status' => $request->status,
            'photo_path' => $photoPath, // Akan bernilai null jika IZIN
            'check_in' => now(),
        ]);

        return redirect()->back()->with('success', 'Absensi '.$request->status.' berhasil dicatat! 🚀');
    }
}
