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
        Schema::create('pertanyer', function (Blueprint $table) {
            $table->unsignedBigInteger('id_producte');
            $table->unsignedBigInteger('id_tipus_producte');
            $table->timestamps();

            $table->primary(['id_producte', 'id_tipus_producte']);
            $table->foreign('id_producte')
                ->references('id_producte')
                ->on('producte')
                ->cascadeOnDelete();
            $table->foreign('id_tipus_producte')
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
        Schema::dropIfExists('pertanyer');
    }
};
