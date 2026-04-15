<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    public function storeOrUpdate(Request $request)
    {
        try {
            DB::beginTransaction();
            
            // Mencari berdasarkan ID, jika ada diupdate, jika tidak dicreate baru
            $job = Job::updateOrCreate(
                ['id' => $request->id],
                $request->all() 
            );
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data Berhasil Disimpan']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $job = Job::findOrFail($id);
            $job->delete();
            return response()->json(['success' => true, 'message' => 'Data Terhapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}