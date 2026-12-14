<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source')->default('online'); // online, whatsapp, telepon, walk_in
            $table->date('scheduled_date');
            $table->string('scheduled_time')->nullable();
            $table->text('complaint');
            $table->text('inspection_notes')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, diperiksa, dikerjakan, selesai, diambil, dibatalkan
            $table->unsignedBigInteger('estimated_cost')->default(0);
            $table->unsignedBigInteger('total_cost')->default(0);
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->string('payment_status')->default('belum_bayar'); // belum_bayar, dp, lunas
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
