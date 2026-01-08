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
        Schema::create('form_consults', function (Blueprint $table) {
            $table->id();
            $table->string('nombreCompleto');
            $table->string('nombreEmpresa');
            $table->string('whatsappNumero');
            $table->string('email');
            $table->string('tipoServicio');
            $table->text('consulta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_consults');
    }
};
