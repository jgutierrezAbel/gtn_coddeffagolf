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
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creado_por')->constrained('usuarios')->restrictOnDelete();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->text('objetivo_general')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_final')->nullable();
            $table->decimal('presupuesto_total', 15, 2)->default(0);
            $table->enum('estado', ['planificacion', 'activo', 'pausado', 'finalizado', 'cancelado'])->default('planificacion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
