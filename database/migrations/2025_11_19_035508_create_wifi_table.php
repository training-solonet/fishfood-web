<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wifi', function (Blueprint $table) {
            $table->id();
            $table->string('network_name');
            $table->string('network_password');
            $table->ipAddress('ip_address')->nullable();
            $table->integer('signal_strength')->nullable();
            $table->enum('network_status', ['connected', 'disconnected'])->default('disconnected');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wifi');
    }
};
