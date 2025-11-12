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
        Schema::create('desc_tip_cli', function (Blueprint $table) {
            $table->unsignedBigInteger('id_tipus_client');
            $table->unsignedBigInteger('id_idioma');
            $table->string('descripcio_tipus_client', 255);
            $table->timestamps();

            $table->primary(['id_tipus_client', 'id_idioma']);
            $table->foreign('id_tipus_client')
                ->references('id_tipus_client')
                ->on('tipus_client')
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
        Schema::dropIfExists('desc_tip_cli');
    }
};
