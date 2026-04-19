<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('smartphones', function (Blueprint $table) {
            $table->text('imagenes_colores')->nullable()->after('imagen');
        });
    }

    public function down(): void
    {
        Schema::table('smartphones', function (Blueprint $table) {
            $table->dropColumn('imagenes_colores');
        });
    }
};
