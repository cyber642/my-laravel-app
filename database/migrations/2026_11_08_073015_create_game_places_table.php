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
        Schema::create('game_places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id');
            $table->foreignId('place_id');
            $table->timestamps();

            $table->foreign('game_id', 'game_place_game_fk')->references('id')->on('games');
            $table->foreign('place_id', 'game_place_place_fk')->references('id')->on('places');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_places');
    }
};
