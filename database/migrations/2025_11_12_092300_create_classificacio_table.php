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
        Schema::create('classificacio', function (Blueprint $table) {
            $table->bigIncrements('id_classid');
            $table->unsignedBigInteger('id_tipus_generic');
            $table->unsignedBigInteger('id_tipus_especific');
            $table->timestamps();

            $table->foreign('id_tipus_generic')
                ->references('id_tipus_producte')
                ->on('tipus_producte')
                ->cascadeOnDelete();
            $table->foreign('id_tipus_especific')
                ->references('id_tipus_producte')
                ->on('tipus_producte')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classificacio');
    }
};
