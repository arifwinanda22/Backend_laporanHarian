<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LaporanPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'laporan_pekerjaans';

    protected $fillable = [
        'user_id',
        'id_pekerjaan',
        'tanggal',
        'jenis_pekerjaan',
        'bagian',
        'petugas',
        'deskripsi',
        'lampiran',
        'status',
    ];

    protected $casts = [
        'lampiran' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        // 1. Isi otomatis kolom id_pekerjaan sebelum data baru disimpan ke database
        static::creating(function ($pekerjaan) {
            if (empty($pekerjaan->id_pekerjaan)) {
                $nextId = (static::max('id') ?? 0) + 1;
                $userId = $pekerjaan->user_id ?? auth()->id() ?? 1;
                $pekerjaan->id_pekerjaan = sprintf('P%d-%04d', $userId, $nextId);
            }
        });

        // 2. Jalankan auto-archiving saat status diubah menjadi 'Selesai'
        static::updated(function ($pekerjaan) {
            if ($pekerjaan->isDirty('status') && strtolower($pekerjaan->status) === 'selesai') {
                $urutan = ArsipDokumen::whereYear('created_at', now()->year)->count() + 1;
                $nomorArsip = sprintf(
                    'ARS/%s/%s/%04d',
                    strtoupper(substr($pekerjaan->bagian ?? 'SDM', 0, 3)),
                    now()->format('Y/m'),
                    $urutan
                );

                ArsipDokumen::firstOrCreate(
                    ['pekerjaan_id' => $pekerjaan->id],
                    [
                        'approved_by' => auth()->id(),
                        'nomor_arsip' => $nomorArsip,
                        'kode_klasifikasi' => 'KP.04 - ' . ($pekerjaan->jenis_pekerjaan ?? 'Umum'),
                        'judul_dokumen' => $pekerjaan->deskripsi ?? 'Laporan Pekerjaan ' . $pekerjaan->id,
                        'file_lampiran' => $pekerjaan->lampiran,
                        'hasil_ocr_text' => $pekerjaan->deskripsi,
                        'status_retensi' => 'Aktif',
                        'tanggal_retensi_aktif' => Carbon::now()->addYears(2),
                        'tanggal_retensi_inaktif' => Carbon::now()->addYears(5),
                    ]
                );
            }
        });
    }
}