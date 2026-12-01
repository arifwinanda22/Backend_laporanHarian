<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('arsip_dokumens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pekerjaan_id')->unique(); 
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->string('nomor_arsip')->unique(); 
            $table->string('kode_klasifikasi');
            $table->string('judul_dokumen');
            $table->json('file_lampiran')->nullable(); 
            $table->text('hasil_ocr_text')->nullable();
            $table->enum('status_retensi', ['Aktif', 'Inaktif', 'Usul Musnah'])->default('Aktif');
            $table->date('tanggal_retensi_aktif');
            $table->date('tanggal_retensi_inaktif');
            $table->timestamps();

            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_dokumens');
    }
};