<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Ketua tim
            $table->string('school_name'); // Nama Sekolah
            $table->string('email');
            $table->string('mentor_name'); // Nama Pendamping
            $table->string('mentor_phone'); // No WA Pendamping
            $table->enum('level', ['PMR Mula', 'PMR Madya', 'PMR Wira', 'KSR']); // Tingkatan
            $table->integer('member_count')->default(10); // Jumlah Anggota
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('teams');
    }
};