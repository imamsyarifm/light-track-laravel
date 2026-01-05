<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelompok;
use Illuminate\Http\Request;
use Exception;

class KelompokController extends Controller
{
    public function index()
    {
        try {
            $kelompoks = Kelompok::all();
            
            return response()->json([
                'message' => 'Daftar kelompok berhasil diambil',
                'data' => $kelompoks
            ], 200);
            
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }
}