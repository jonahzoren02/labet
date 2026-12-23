<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projections', function (Blueprint $table) {
            $table->decimal('precio', 12, 2)->default(0)->after('cantidad_proyectada');
        });
    }

    public function down(): void
    {
        Schema::table('projections', function (Blueprint $table) {
            $table->dropColumn('precio');
        });
    }
};
