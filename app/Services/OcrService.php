<?php

namespace App\Services;

use Smalot\PdfParser\Parser;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Log;

class OcrService
{
    public static function extractAllDocuments(?array $lampiran): string
    {
        if (empty($lampiran)) {
            return '';
        }

        $labelDokumen = [
            0 => 'DOKUMEN 1 (SURAT TUGAS / SPK)',
            1 => 'DOKUMEN 2 (DOKUMENTASI KEGIATAN)',
            2 => 'DOKUMEN 3 (LOG PENGECEKAN TEKNIS)',
            3 => 'DOKUMEN 4 (BERITA ACARA / BAPP)',
        ];

        $hasilGabungan = [];

        foreach ($lampiran as $index => $relativePath) {
            $fullPath = storage_path('app/public/' . $relativePath);

            if (!file_exists($fullPath)) {
                continue;
            }

            $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
            $teksTerbaca = '';

            try {
                if ($ext === 'pdf') {
                    $parser = new Parser();
                    $pdf = $parser->parseFile($fullPath);
                    $teksTerbaca = trim($pdf->getText());
                } elseif (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    $teksTerbaca = trim(
                        (new TesseractOCR($fullPath))->lang('ind', 'eng')->run()
                    );
                }
            } catch (\Throwable $e) {
                Log::warning("Gagal membaca OCR pada {$relativePath}: " . $e->getMessage());
            }

            if (!empty($teksTerbaca)) {
                $header = $labelDokumen[$index] ?? ('DOKUMEN ' . ($index + 1));
                // Bersihkan spasi/baris berlebih agar rapi untuk pencarian full-text
                $teksBersih = preg_replace('/\s+/', ' ', $teksTerbaca);
                $hasilGabungan[] = "[{$header}]: {$teksBersih}";
            }
        }

        return implode("\n\n", $hasilGabungan);
    }
}