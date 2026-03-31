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
        Schema::create('damage_sub_indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicator_id')
                ->constrained('damage_indicators')
                ->cascadeOnDelete()
                ->comment('FK ke damage_indicators');

            $table->string('name')
                ->comment('Nama sub-indikator (contoh: Retak, Roboh, Sewa Alat)');

            $table->text('description')->nullable()
                ->comment('Deskripsi detail sub-indikator');

            $table->decimal('default_weight', 5, 2)->nullable()
                ->comment('Bobot default untuk kerusakan (%)');

            $table->enum('default_duration_unit', ['hari', 'bulan', 'tahun'])->nullable()
                ->comment('Unit durasi default untuk kerugian');

            $table->timestamps();
            $table->softDeletes();

            // Index untuk performa query
            $table->index('indicator_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_sub_indicators');
    }
};
