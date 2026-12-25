<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('pickup_return_schedules', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('address');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'patokan')) {
                $table->text('patokan')->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'kelurahan')) {
                $table->string('kelurahan', 100)->nullable()->after('patokan');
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
        });
    }

    public function down(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            $table->dropColumn([
                'latitude', 'longitude', 'patokan',
                'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
            ]);
        });
    }
};