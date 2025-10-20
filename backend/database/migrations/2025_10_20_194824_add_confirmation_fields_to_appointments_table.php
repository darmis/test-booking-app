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
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('status', ['pending_confirmation', 'confirmed', 'cancelled', 'expired'])->default('pending_confirmation')->change();
            $table->string('confirmation_token', 64)->unique()->nullable();
            $table->timestamp('confirmation_sent_at')->nullable();
            $table->timestamp('confirmation_expires_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->string('confirmation_ip')->nullable();
            $table->text('confirmation_notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('status', ['confirmed', 'cancelled', 'completed'])->default('confirmed')->change();
            $table->dropColumn([
                'confirmation_token',
                'confirmation_sent_at',
                'confirmation_expires_at',
                'confirmed_at',
                'confirmation_ip',
                'confirmation_notes'
            ]);
        });
    }
};
