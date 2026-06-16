<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->enum('provider', ['midtrans','xendit','manual'])->default('manual');
            $table->string('method')->nullable(); // va_bca, qris, cc, dll
            $table->decimal('amount', 15, 2)->default(0);
            $table->enum('status', ['pending','paid','failed','refunded'])->default('pending');
            $table->dateTime('paid_at')->nullable();
            $table->string('reference')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
