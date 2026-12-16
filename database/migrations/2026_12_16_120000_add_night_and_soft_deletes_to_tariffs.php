<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tariffs', function (Blueprint $table) {
            $table->boolean('is_night')->default(false);
            $table->softDeletes();
        });

        DB::table('tariffs')->where('name', 'Ночной')->update(['is_night' => true]);
    }

    public function down(): void
    {
        Schema::table('tariffs', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn('is_night');
        });
    }
};
