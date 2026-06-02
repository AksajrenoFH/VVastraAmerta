<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('estimated_day')->after('unit')->default(1);
        });

        // Migrate data lama: hitung selisih hari dari sekarang ke estimated_date
        // Jika selisihnya <= 0, pakai 1 sebagai default
        if (DB::getDriverName() === 'sqlite') {
            DB::statement("
                UPDATE services
                SET estimated_day = 1
            ");
        } else {
            DB::statement("
                UPDATE services
                SET estimated_day = GREATEST(1, DATEDIFF(estimated_date, CURDATE()))
            ");
        }

        // Hapus kolom lama
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('estimated_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tambah kembali kolom estimated_date
        Schema::table('services', function (Blueprint $table) {
            $table->date('estimated_date')->after('unit')->nullable();
        });

        // Migrate data balik: hitung tanggal dari hari ini + estimated_day
        if (DB::getDriverName() === 'sqlite') {
            DB::statement("
                UPDATE services
                SET estimated_date = date('now', '+' || estimated_day || ' day')
            ");
        } else {
            DB::statement("
                UPDATE services
                SET estimated_date = DATE_ADD(CURDATE(), INTERVAL estimated_day DAY)
            ");
        }

        // Hapus kolom estimated_day
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('estimated_day');
        });
    }
};
