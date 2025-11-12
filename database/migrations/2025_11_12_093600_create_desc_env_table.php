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
        Schema::create('desc_env', function (Blueprint $table) {
            $table->unsignedBigInteger('id_enviament');
            $table->unsignedBigInteger('id_idioma');
            $table->string('descripcio', 255);
            $table->timestamps();

            $table->primary(['id_enviament', 'id_idioma']);
            $table->foreign('id_enviament')
                ->references('id_enviament')
                ->on('forma_enviament')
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
        Schema::dropIfExists('desc_env');
    }
};
