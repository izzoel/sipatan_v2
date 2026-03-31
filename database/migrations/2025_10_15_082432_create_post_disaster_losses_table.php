<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Migration untuk tabel post_disaster_losses
     * Menyimpan totalisasi nilai kerusakan dan kerugian per laporan
     * Untuk performa dan reporting, auto-update oleh observer
     */
    public function up(): void
    {
        Schema::create('post_disaster_losses', function (Blueprint $table) {
            $table->id();

            // Relasi ke laporan pasca bencana (unique, one-to-one)
            $table->foreignId('post_disaster_report_id')
                ->unique()
                ->constrained('post_disaster_reports')
                ->onDelete('cascade')
                ->comment('Laporan pasca bencana terkait');

            // Total nilai kerusakan
            $table->decimal('total_damage_value', 18, 2)
                ->default(0)
                ->comment('Total nilai kerusakan dari semua assessment (Rp)');

            // Total nilai kerugian
            $table->decimal('total_loss_value', 18, 2)
                ->default(0)
                ->comment('Total nilai kerugian dari semua assessment (Rp)');

            // Waktu perhitungan terakhir
            $table->timestamp('computed_at')
                ->nullable()
                ->comment('Waktu terakhir total dihitung');

            // Audit fields
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang membuat record');

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang terakhir mengupdate record');

            $table->timestamps();

            // Index untuk query
            $table->index('post_disaster_report_id');
            $table->index('computed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_disaster_losses');
    }
};
