<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'customer_payment_choice')) {
                $table->enum('customer_payment_choice', [
                    'tunai_di_toko',
                    'transfer_bank',
                    'qris_manual',
                    'lainnya',
                ])->nullable()->after('invoice_status');
            }
            if (!Schema::hasColumn('invoices', 'customer_choice_at')) {
                $table->timestamp('customer_choice_at')->nullable()->after('customer_payment_choice');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['customer_payment_choice', 'customer_choice_at']);
        });
    }
};