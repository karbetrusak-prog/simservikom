<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('pickup_return_schedules', 'payment_method_kurir')) {
                $table->string('payment_method_kurir', 100)->nullable()->after('customer_approved_fee');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'bukti_pembayaran_kurir')) {
                $table->string('bukti_pembayaran_kurir', 255)->nullable()->after('payment_method_kurir');
            }
            if (!Schema::hasColumn('pickup_return_schedules', 'paid_at_kurir')) {
                $table->timestamp('paid_at_kurir')->nullable()->after('bukti_pembayaran_kurir');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pickup_return_schedules', function (Blueprint $table) {
            $table->dropColumn(['payment_method_kurir', 'bukti_pembayaran_kurir', 'paid_at_kurir']);
        });
    }
};