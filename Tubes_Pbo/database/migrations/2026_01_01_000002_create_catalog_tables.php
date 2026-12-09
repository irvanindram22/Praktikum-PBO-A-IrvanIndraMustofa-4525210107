<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('play_station_types', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->text('description')->nullable(); $t->timestamps();
        });
        Schema::create('play_stations', function (Blueprint $t) {
            $t->id(); $t->foreignId('play_station_type_id')->constrained()->restrictOnDelete();
            $t->string('code')->unique(); $t->string('condition')->default('good');
            $t->unsignedBigInteger('hourly_rate'); $t->string('status')->default('available'); $t->timestamps();
        });
        Schema::create('game_categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->text('description')->nullable(); $t->timestamps();
        });
        Schema::create('games', function (Blueprint $t) {
            $t->id(); $t->foreignId('game_category_id')->constrained()->restrictOnDelete();
            $t->string('title'); $t->text('description')->nullable(); $t->string('status')->default('active'); $t->timestamps();
        });
        Schema::create('game_play_station_type', function (Blueprint $t) {
            $t->id(); $t->foreignId('game_id')->constrained()->cascadeOnDelete();
            $t->foreignId('play_station_type_id')->constrained()->cascadeOnDelete();
            $t->unique(['game_id', 'play_station_type_id']); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('game_play_station_type'); Schema::dropIfExists('games');
        Schema::dropIfExists('game_categories'); Schema::dropIfExists('play_stations'); Schema::dropIfExists('play_station_types');
    }
};
