<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('calon_mahasiswa', function (Blueprint $table): void {
            $table->id();
            $table->string('nama');
            $table->string('nisn')->unique();
            $table->foreignId('prodi_id')->constrained('prodi');
            $table->double('penghasilan_ortu');
            $table->double('tagihan_listrik');
            $table->unsignedInteger('tanggungan_anak');
            $table->unsignedInteger('kondisi_ortu');
            $table->enum('status_pengajuan', ['draft', 'dikirim_lkm', 'terverifikasi', 'revisi'])->default('draft');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('dokumen', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('calon_id')->constrained('calon_mahasiswa')->cascadeOnDelete();
            $table->string('jenis');
            $table->string('file_path');
            $table->boolean('is_valid')->default(false);
            $table->timestamps();
        });

        Schema::create('kriteria', function (Blueprint $table): void {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->double('bobot');
            $table->enum('tipe', ['benefit', 'cost']);
            $table->timestamps();
        });

        Schema::create('sub_kriteria', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kriteria_id')->constrained('kriteria')->cascadeOnDelete();
            $table->string('label');
            $table->double('min_value');
            $table->double('max_value');
            $table->double('skor');
            $table->timestamps();
        });

        Schema::create('nilai', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('calon_id')->constrained('calon_mahasiswa')->cascadeOnDelete();
            $table->foreignId('kriteria_id')->constrained('kriteria')->cascadeOnDelete();
            $table->double('nilai_asli');
            $table->double('skor');
            $table->timestamps();
            $table->unique(['calon_id', 'kriteria_id']);
        });

        Schema::create('hasil_moora', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('calon_id')->constrained('calon_mahasiswa')->cascadeOnDelete();
            $table->foreignId('prodi_id')->constrained('prodi');
            $table->double('nilai_yi');
            $table->unsignedInteger('ranking');
            $table->enum('status_kirim', ['draft', 'terkirim'])->default('draft');
            $table->timestamps();
        });

        Schema::create('keputusan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('hasil_id')->constrained('hasil_moora')->cascadeOnDelete();
            $table->foreignId('prodi_id')->constrained('prodi');
            $table->foreignId('ditetapkan_oleh')->constrained('users');
            $table->enum('status', ['diterima', 'cadangan', 'ditolak'])->default('diterima');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keputusan');
        Schema::dropIfExists('hasil_moora');
        Schema::dropIfExists('nilai');
        Schema::dropIfExists('sub_kriteria');
        Schema::dropIfExists('kriteria');
        Schema::dropIfExists('dokumen');
        Schema::dropIfExists('calon_mahasiswa');
    }
};
