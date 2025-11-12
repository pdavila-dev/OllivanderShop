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
        Schema::create('desc_prod', function (Blueprint $table) {
            $table->unsignedBigInteger('id_producte');
            $table->unsignedBigInteger('id_idioma');
            $table->string('descripcio_curta', 255);
            $table->text('descripcio_llarga')->nullable();
            $table->timestamps();

            $table->primary(['id_producte', 'id_idioma']);
            $table->foreign('id_producte')
                ->references('id_producte')
                ->on('producte')
                ->cascadeOnDelete();
            $table->foreign('id_idioma')
                ->references('id_idioma')
                ->on('idioma')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desc_prod');
    }
};
