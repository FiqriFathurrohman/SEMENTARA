<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Labor;
use App\Models\Brand;
use Illuminate\Http\Request;

final class LaborController extends Controller
{
    public function index()
    {
        $labors = Labor::orderBy('brand', 'asc')->get();
        $brands = Brand::orderBy('name', 'asc')->get();
        
        return view('labor', compact('labors', 'brands'));
    }

    public function store(Request $request)
    {
        // Samakan validasi dengan input yang ada di UI baru
        $request->validate([
            'brand' => 'required',
            'unit_category' => 'required', // Sesuaikan
            'unit_type' => 'nullable',
            'job_level' => 'required',
            'price_brand' => 'required|numeric', // Sesuaikan
            'price_technician' => 'required|numeric', // Sesuaikan
        ]);

        Labor::create($request->all());

        return back()->with('success', 'Data jasa berhasil disimpan!');
    }

    // Tambahkan fungsi Update agar tombol Edit juga berfungsi
    public function update(Request $request, $id)
    {
        $request->validate([
            'brand' => 'required',
            'unit_category' => 'required',
            'job_level' => 'required',
            'price_brand' => 'required|numeric',
            'price_technician' => 'required|numeric',
        ]);

        $labor = Labor::findOrFail($id);
        $labor->update($request->all());

        return back()->with('success', 'Data jasa berhasil diupdate!');
    }

    public function destroy(int $id)
    {
        Labor::findOrFail($id)->delete();
        return back()->with('success', 'Data jasa berhasil dihapus!');
    }
}