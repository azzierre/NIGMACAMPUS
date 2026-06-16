<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT
            $table->string('name', 191);
            $table->string('code', 64)->unique();
            $table->enum('type', ['universitas','politeknik','sekolah_tinggi','institut','lainnya']);
            $table->text('address')->nullable();
            $table->string('city', 191)->nullable();
            $table->string('province', 191)->nullable();
            $table->string('phone', 64)->nullable();
            $table->string('email', 191)->nullable();
            $table->enum('status', ['trial','active','suspended','inactive'])->default('trial');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->string('logo_url', 255)->nullable();
            $table->json('theme')->nullable();
            $table->timestamps();
            $table->softDeletes(); // deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
