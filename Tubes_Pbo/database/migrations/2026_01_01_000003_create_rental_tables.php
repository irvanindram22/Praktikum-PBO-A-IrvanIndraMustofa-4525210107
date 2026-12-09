<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rentals', function (Blueprint $t) {
            $t->id(); $t->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $t->dateTime('starts_at'); $t->dateTime('ends_at'); $t->unsignedBigInteger('total_amount');
            $t->string('status')->default('pending'); $t->text('notes')->nullable(); $t->timestamps();
            $t->index(['starts_at', 'ends_at', 'status']);
        });
        Schema::create('rental_details', function (Blueprint $t) {
            $t->id(); $t->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $t->foreignId('play_station_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('duration_hours'); $t->unsignedBigInteger('hourly_rate');
            $t->unsignedBigInteger('subtotal'); $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('rental_id')->constrained()->restrictOnDelete();
            $t->string('method'); $t->unsignedBigInteger('amount'); $t->string('status')->default('pending');
            $t->string('reference')->nullable(); $t->timestamps();
        });
        Schema::create('returns', function (Blueprint $t) {
            $t->id(); $t->foreignId('rental_id')->unique()->constrained()->restrictOnDelete();
            $t->dateTime('returned_at'); $t->string('condition'); $t->unsignedInteger('late_hours')->default(0);
            $t->unsignedBigInteger('fine_amount')->default(0); $t->text('notes')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('returns'); Schema::dropIfExists('payments');
        Schema::dropIfExists('rental_details'); Schema::dropIfExists('rentals');
    }
};
