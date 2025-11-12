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
        Schema::create('client_no_registrat', function (Blueprint $table) {
            $table->unsignedBigInteger('id_client');
            $table->timestamps();

            $table->primary('id_client');
            $table->foreign('id_client')
                ->references('id_client')
                ->on('client')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_no_registrat');
    }
};
