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
        Schema::create('factura_enviament', function (Blueprint $table) {
            $table->bigIncrements('id_fact_env');
            $table->string('nif', 20)->nullable();
            $table->string('nom', 50)->nullable();
            $table->string('cognoms', 100)->nullable();
            $table->string('adreca', 150)->nullable();
            $table->string('poblacio', 100)->nullable();
            $table->string('codi_postal', 12)->nullable();
            $table->string('pais', 60)->nullable();
            $table->string('telefon', 30)->nullable();
            $table->string('fax', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('nomenv', 50)->nullable();
            $table->string('cognomsenv', 100)->nullable();
            $table->string('adrecaenv', 150)->nullable();
            $table->string('poblacioenv', 100)->nullable();
            $table->string('codi_postalenv', 12)->nullable();
            $table->string('paisenv', 60)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factura_enviament');
    }
};
