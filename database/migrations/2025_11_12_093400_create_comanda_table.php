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
        Schema::create('comanda', function (Blueprint $table) {
            $table->bigIncrements('id_comanda');
            $table->unsignedBigInteger('id_client');
            $table->unsignedBigInteger('id_fact_env');
            $table->decimal('total_comanda', 12, 2)->default(0);
            $table->date('data_comanda');
            $table->time('hora_inici_compra')->nullable();
            $table->time('hora_fi_compra')->nullable();
            $table->string('adre_ip_compra', 45)->nullable();
            $table->unsignedBigInteger('id_estat');
            $table->string('num_transaccio', 100)->nullable();
            $table->dateTime('data_transaccio')->nullable();
            $table->string('id_resultat_tansaccio', 100)->nullable();
            $table->unsignedBigInteger('id_pagament');
            $table->unsignedBigInteger('id_enviament');
            $table->date('data_lliurament')->nullable();
            $table->time('hora_lliurament')->nullable();
            $table->timestamps();

            $table->foreign('id_client')
                ->references('id_client')
                ->on('client')
                ->restrictOnDelete();
            $table->foreign('id_fact_env')
                ->references('id_fact_env')
                ->on('factura_enviament')
                ->restrictOnDelete();
            $table->foreign('id_estat')
                ->references('id_estat')
                ->on('estat_comanda')
                ->restrictOnDelete();
            $table->foreign('id_pagament')
                ->references('id_pagament')
                ->on('forma_pagament')
                ->restrictOnDelete();
            $table->foreign('id_enviament')
                ->references('id_enviament')
                ->on('forma_enviament')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comanda');
    }
};
