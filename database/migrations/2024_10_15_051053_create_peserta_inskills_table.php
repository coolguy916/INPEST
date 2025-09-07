<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peserta_inskill', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->default(0);
            $table->unsignedBigInteger('pembayaran_id')->default(0);
            $table->unsignedBigInteger('ktp_ketua_id')->default(0);
            $table->unsignedBigInteger('ktp_anggota_id')->nullable()->default(0);
            $table->unsignedBigInteger('file_id')->nullable()->default(0);
            $table->string('nama_tim');
            $table->string('asal_sekolah');
            $table->string('subtema');
            $table->json("nama_lengkap");
            $table->json("peserta_wa");
            $table->string("link_drive");
            $table->timestamps();

            $table->foreign('user_id')
            ->references('id')
            ->on('users')
            ->onDelete('cascade');

            $table->foreign('ktp_ketua_id')
            ->references('id')
            ->on('kartu_identitas_peserta')
            ->onDelete('cascade');

            $table->foreign('ktp_anggota_id')
            ->references('id')
            ->on('kartu_identitas_peserta')
            ->onDelete('cascade');

            $table->foreign('file_id')
            ->references('id')
            ->on('file_inskill')
            ->onDelete('cascade');

            $table->foreign('pembayaran_id')
            ->references('id')
            ->on('bukti_pembayaran')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_inskills');
    }
};
