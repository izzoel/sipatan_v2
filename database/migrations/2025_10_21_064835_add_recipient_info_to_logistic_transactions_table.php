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
        Schema::table('logistic_transactions', function (Blueprint $table) {
            $table->string('foto_ktp')->nullable()->comment('Foto KTP penerima logistik (hanya untuk transaksi keluar)');
            $table->string('nik', 16)->nullable()->comment('NIK penerima logistik (hanya untuk transaksi keluar)');
            $table->text('alamat_lengkap')->nullable()->comment('Alamat lengkap penerima logistik (hanya untuk transaksi keluar)');
            $table->string('no_hp', 15)->nullable()->comment('No HP penerima logistik (hanya untuk transaksi keluar)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logistic_transactions', function (Blueprint $table) {
            $table->dropColumn(['foto_ktp', 'nik', 'alamat_lengkap', 'no_hp']);
        });
    }
};
