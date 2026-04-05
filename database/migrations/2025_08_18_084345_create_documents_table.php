<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->enum('type', [
                'surat_tugas',          // Upload Surat Tugas
                'kta_idcard',           // Upload KTA / IDCard dari SIAMO
                'foto_peserta',         // Upload Foto Peserta
                'data_anggota',         // Upload Data Anggota
                'bukti_pembayaran'      // Upload Bukti Pembayaran
            ]);
            $table->string('original_name'); // Nama file asli
            $table->string('file_path'); // Path file di server
            $table->string('file_size'); // Ukuran file
            $table->string('mime_type'); // Tipe file
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
};