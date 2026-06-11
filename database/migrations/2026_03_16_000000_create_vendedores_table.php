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
        Schema::create('vendedores_master', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('vendedor');
            $blueprint->string('razon_social');
            $blueprint->decimal('latitud', 10, 8)->nullable();
            $blueprint->decimal('longitud', 11, 8)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendedores_master');
    }
};
