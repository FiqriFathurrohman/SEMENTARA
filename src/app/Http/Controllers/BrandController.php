<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class BrandController extends Controller
{
    /**
     * Menampilkan halaman daftar brand
     */
    public function index()
    {
        // Mengambil semua brand diurutkan dari A-Z
        $brands = Brand::orderBy('name', 'asc')->get();

        // Memanggil file: resources/views/brand.blade.php
        return view('brand', compact('brands'));
    }

    /**
     * Menyimpan data brand baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
        ], [
            'name.required' => 'Nama brand wajib diisi!',
            'name.unique'   => 'Brand ini sudah terdaftar di sistem.',
        ]);

        try {
            Brand::create([
                'name' => strtoupper($request->name), // Otomatis Uppercase biar rapi
                'is_active' => $request->has('is_active') ? true : false,
            ]);

            return back()->with('success', 'Brand ' . $request->name . ' berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah brand: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus data brand
     */
    public function destroy(int $id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $brandName = $brand->name;
            $brand->delete();

            return back()->with('success', 'Brand ' . $brandName . ' telah dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus brand.');
        }
    }

    /**
     * Toggle status aktif/non-aktif brand (Opsional untuk AJAX/UI)
     */
    public function toggleStatus($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->is_active = !$brand->is_active;
        $brand->save();

        return back();
    }
}