<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            // latitude & longitude sudah ditambahkan oleh migrasi 2026_12_20_042832
            // jadi di sini hanya tambahkan kolom wilayah & patokan yang belum ada.

            if (!Schema::hasColumn('pickup_return_schedules', 'kelurahan')) {
                $table->string('kelurahan', 100)->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'kecamatan')) {
                $table->string('kecamatan', 100)->nullable()->after('kelurahan');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'kota')) {
                $table->string('kota', 100)->nullable()->after('kecamatan');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'provinsi')) {
                $table->string('provinsi', 100)->nullable()->after('kota');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'kode_pos')) {
                $table->string('kode_pos', 10)->nullable()->after('provinsi');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'patokan')) {
                $table->text('patokan')->nullable()->after('kode_pos');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            $table->dropColumn([
                'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos', 'patokan'
            ]);
        });
    }
};