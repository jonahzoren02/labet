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
        Schema::create('seller_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('sellers')->cascadeOnDelete();
            $table->unsignedSmallInteger('anio');
            $table->decimal('meta_anual', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['seller_id', 'anio'], 'seller_goal_unique_year');
        });

        if (Schema::hasColumn('sellers', 'meta_anual')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->dropColumn('meta_anual');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_goals');

        if (! Schema::hasColumn('sellers', 'meta_anual')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->decimal('meta_anual', 12, 2)->default(0)->after('linea');
            });
        }
    }
};
