<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('pickup_return_schedules', 'admin_verified_kurir')) {
                $table->boolean('admin_verified_kurir')->default(0)->after('paid_at_kurir');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'admin_verified_at')) {
                $table->timestamp('admin_verified_at')->nullable()->after('admin_verified_kurir');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            if (Schema::hasColumn('pickup_return_schedules', 'admin_verified_kurir')) {
                $table->dropColumn('admin_verified_kurir');
            }
            if (Schema::hasColumn('pickup_return_schedules', 'admin_verified_at')) {
                $table->dropColumn('admin_verified_at');
            }
        });
    }
};