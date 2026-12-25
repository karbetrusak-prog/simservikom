<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('return_records', function (Blueprint $table) {
            if (!Schema::hasColumn('return_records', 'destination_address')) {
                $table->text('destination_address')->nullable()->after('recipient_phone');
            }
            if (!Schema::hasColumn('return_records', 'patokan')) {
                $table->text('patokan')->nullable()->after('destination_address');
            }
            if (!Schema::hasColumn('return_records', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('patokan');
            }
            if (!Schema::hasColumn('return_records', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (!Schema::hasColumn('return_records', 'kelurahan')) {
                $table->string('kelurahan', 100)->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('return_records', 'kecamatan')) {
                $table->string('kecamatan', 100)->nullable()->after('kelurahan');
            }
            if (!Schema::hasColumn('return_records', 'kota')) {
                $table->string('kota', 100)->nullable()->after('kecamatan');
            }
            if (!Schema::hasColumn('return_records', 'provinsi')) {
                $table->string('provinsi', 100)->nullable()->after('kota');
            }
            if (!Schema::hasColumn('return_records', 'kode_pos')) {
                $table->string('kode_pos', 10)->nullable()->after('provinsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('return_records', function (Blueprint $table) {
            $table->dropColumn([
                'destination_address',
                'patokan',
                'latitude',
                'longitude',
                'kelurahan',
                'kecamatan',
                'kota',
                'provinsi',
                'kode_pos',
            ]);
        });
    }
};