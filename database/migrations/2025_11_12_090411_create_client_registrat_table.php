<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client_registrat', function (Blueprint $table) {
            $table->unsignedBigInteger('id_client');
            $table->string('nif', 20)->nullable();
            $table->string('nom', 50)->nullable();
            $table->string('cognoms', 100)->nullable();
            $table->string('email', 100)->unique();
            $table->string('contrasenya', 255);
            $table->string('pregunta', 255)->nullable();
            $table->string('resposta', 255)->nullable();
            $table->date('data_naixement')->nullable();
            $table->string('estat_civil', 20)->nullable();
            $table->date('data_primera_compra')->nullable();
            $table->date('data_darrera_compra')->nullable();
            $table->decimal('import_acumulat_compres', 12, 2)->default(0);
            $table->unsignedInteger('nombre_compres')->default(0);
            $table->boolean('baixa_logica')->default(false);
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
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('client_registrat');
    }
};
