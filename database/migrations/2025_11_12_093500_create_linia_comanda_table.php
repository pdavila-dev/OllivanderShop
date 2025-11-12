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
        Schema::create('linia_comanda', function (Blueprint $table) {
            $table->bigIncrements('id_linia');
            $table->unsignedBigInteger('id_comanda');
            $table->unsignedBigInteger('id_producte');
            $table->string('descripcio', 255)->nullable();
            $table->unsignedInteger('unitats')->default(1);
            $table->decimal('preu_unitari_brut', 12, 2);
            $table->decimal('dte', 5, 2)->default(0);
            $table->decimal('preu_net', 12, 2);
            $table->timestamps();

            $table->foreign('id_comanda')
                ->references('id_comanda')
                ->on('comanda')
                ->cascadeOnDelete();
            $table->foreign('id_producte')
                ->references('id_producte')
                ->on('producte')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('linia_comanda');
    }
};
