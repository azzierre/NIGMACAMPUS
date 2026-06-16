<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable()->index(); // Tenant bisa null (superadmin)
            $table->unsignedBigInteger('user_id')->nullable()->index();   // User bisa null (system log)
            $table->string('action');                                     // Aksi (CREATE, UPDATE, DELETE, LOGIN, dll.)
            $table->text('description')->nullable();                      // Detail aksi
            $table->string('ip_address', 45)->nullable();                 // IPv4 / IPv6
            $table->text('user_agent')->nullable();                       // Browser/Device info
            $table->timestamps();

            // relasi opsional
            // $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('set null');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
