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
        Schema::create('peserta_invisday', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->default(0);
            $table->unsignedBigInteger('kuota_id')->default(0);
            $table->unsignedBigInteger("pembayaran_id")->default(0);
            $table->string("tipe_peserta");
            $table->json("nama_lengkap");
            $table->json("peserta_wa");
            $table->string("asal_sekolah");
            $table->string("nama_pendamping");
            $table->string("pendamping_wa");
            $table->string("link_drive");
            $table->timestamps();

            $table->foreign('user_id')
            ->references('id')
            ->on('users')
            ->onDelete('cascade');

            $table->foreign('kuota_id')
            ->references('id')
            ->on('kuota_invisdays')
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
        //
    }
};
