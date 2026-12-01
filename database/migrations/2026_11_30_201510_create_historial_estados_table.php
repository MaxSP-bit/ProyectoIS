<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_estados', function (Blueprint $table) {
            $table->id('hies_id');
            $table->unsignedBigInteger('docu_id_documento');
            $table->unsignedBigInteger('esdo_id_estado_anterior')->nullable();
            $table->unsignedBigInteger('esdo_id_estado_nuevo');
            $table->unsignedBigInteger('empleado_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_estados');
    }
};
