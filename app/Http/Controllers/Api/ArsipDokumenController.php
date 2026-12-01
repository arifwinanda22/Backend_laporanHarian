<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArsipDokumen;
use Illuminate\Http\Request;

class ArsipDokumenController extends Controller
{
    public function index(Request $request)
    {
        $query = ArsipDokumen::latest();

        if ($request->filled('search')) {
            $keyword = strtolower($request->search);
            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(nomor_arsip) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(judul_dokumen) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(kode_klasifikasi) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(hasil_ocr_text) LIKE ?', ["%{$keyword}%"]);
            });
        }

        if ($request->filled('status_retensi')) {
            $query->where('status_retensi', $request->status_retensi);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }
}