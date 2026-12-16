<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 40)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('professional_id')->nullable()->constrained('professionals')->nullOnDelete();
            $table->foreignId('pro_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ibu_name', 120);
            $table->string('pro_name', 150);
            $table->string('pro_specialization', 180)->nullable();
            $table->date('date');
            $table->string('time', 30);
            $table->string('media', 120)->default('Google Meet (Panggilan Video)');
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('Menunggu')->index();
            $table->string('fee_label', 80)->nullable();
            $table->unsignedInteger('fee_amount')->default(0);
            $table->string('payment_method', 80)->nullable();
            $table->string('payment_detail', 160)->nullable();
            $table->unsignedInteger('payment_amount')->default(0);
            $table->string('payment_status', 20)->default('Dibayar');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['pro_user_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
