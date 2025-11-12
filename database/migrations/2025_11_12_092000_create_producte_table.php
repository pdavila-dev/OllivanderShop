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
        Schema::create('producte', function (Blueprint $table) {
            $table->bigIncrements('id_producte');
            $table->decimal('preu_actual', 12, 2);
            $table->boolean('es_oferta')->default(false);
            $table->decimal('preu_oferta', 12, 2)->nullable();
            $table->unsignedInteger('estoc_inicial')->default(0);
            $table->unsignedInteger('estoc_actual')->default(0);
            $table->unsignedInteger('estoc_notificacio')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producte');
    }
};
