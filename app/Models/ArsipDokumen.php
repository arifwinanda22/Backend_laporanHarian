<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipDokumen extends Model
{
    use HasFactory;

    protected $table = 'arsip_dokumens';

    protected $fillable = [
        'pekerjaan_id',
        'approved_by',
        'nomor_arsip',
        'kode_klasifikasi',
        'judul_dokumen',
        'file_lampiran',
        'hasil_ocr_text',
        'status_retensi',
        'tanggal_retensi_aktif',
        'tanggal_retensi_inaktif',
    ];

    protected $casts = [
        'file_lampiran' => 'array',
    ];

    public function pekerjaan()
    {
        return $this->belongsTo(LaporanPekerjaan::class, 'pekerjaan_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}