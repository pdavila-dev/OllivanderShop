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
        Schema::create('associacio', function (Blueprint $table) {
            $table->unsignedBigInteger('id_client');
            $table->unsignedBigInteger('id_tipus_client');
            $table->timestamps();

            $table->primary(['id_client', 'id_tipus_client']);
            $table->foreign('id_client')
                ->references('id_client')
                ->on('client')
                ->cascadeOnDelete();
            $table->foreign('id_tipus_client')
                ->references('id_tipus_client')
                ->on('tipus_client')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('associacio');
    }
};
