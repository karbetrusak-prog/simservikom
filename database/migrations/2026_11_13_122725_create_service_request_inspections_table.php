
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_request_inspections', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('service_request_id');
            $table->unsignedBigInteger('admin_id');

            $table->boolean('customer_data_complete')->default(false);
            $table->boolean('device_data_complete')->default(false);
            $table->boolean('complaint_data_complete')->default(false);
            $table->boolean('delivery_data_complete')->default(false);
            $table->boolean('supporting_document_complete')->default(false);

            $table->enum('inspection_result', [
                'lengkap',
                'belum_lengkap'
            ])->default('belum_lengkap');

            $table->text('inspection_notes')->nullable();

            $table->timestamps();

            $table->foreign('service_request_id')
                ->references('id')
                ->on('service_requests')
                ->cascadeOnDelete();

            $table->foreign('admin_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_request_inspections');
    }
};
