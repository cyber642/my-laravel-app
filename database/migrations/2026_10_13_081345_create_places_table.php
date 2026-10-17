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
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->integer('number')->unique(); // номер места
            $table->string('zone', 50)->default('main'); // раздел зоны (main/vip etc)
            $table->string('cpu', 100)->nullable(); // config
            $table->string('gpu', 100)->nullable();
            $table->smallInteger('ram_gb')->nullable();
            $table->decimal('price_per_hour', 8,2); // цена в час конкретного места
            $table->string('status', 20)->default('available'); // available | occupied | maintenance (статус места: доступно | занято | на обслуживании)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
