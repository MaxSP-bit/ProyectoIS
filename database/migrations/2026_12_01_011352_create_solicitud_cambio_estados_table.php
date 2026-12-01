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
        Schema::create('solicitud_cambio_estados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('docu_id_documento')
                ->constrained('documento_', 'docu_id_documento')
                ->cascadeOnDelete();
            $table->foreignId('esdo_estado_solicitado_id')
                ->constrained('estado_documento', 'esdo_id_estado_documento');
            $table->foreignId('solicitante_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('solicitante_nombre');
            $table->string('estado_solicitud')->default('pendiente');
            $table->foreignId('resuelta_por_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('resuelta_por_nombre')->nullable();
            $table->timestamp('resuelta_at')->nullable();
            $table->timestamps();

            $table->index(['estado_solicitud', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitud_cambio_estados');
    }
};
