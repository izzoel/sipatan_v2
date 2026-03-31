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
        Schema::create('disaster_victims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disaster_identification_id')->constrained('disaster_identifications')->onDelete('cascade');
            $table->string('nomor_kk', 16)->comment('Nomor Kartu Keluarga');
            $table->integer('jumlah_jiwa')->comment('Jumlah jiwa dalam KK yang terdampak');
            $table->string('nama_kepala_keluarga')->nullable()->comment('Nama kepala keluarga');
            $table->text('alamat')->nullable()->comment('Alamat keluarga');
            $table->string('no_hp', 15)->nullable()->comment('Nomor HP/WhatsApp');
            $table->text('keterangan')->nullable()->comment('Keterangan tambahan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disaster_victims');
    }
};
