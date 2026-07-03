<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantillas_carnet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colegio_id')->constrained('schools')->cascadeOnDelete();
            $table->string('nombre')->default('Modelo estándar');
            $table->string('color_estudiante', 7)->default('#2563eb');
            $table->string('color_docente', 7)->default('#059669');
            $table->string('color_director', 7)->default('#7c3aed');
            $table->string('color_secretaria', 7)->default('#d97706');
            $table->string('color_visitante', 7)->default('#64748b');
            $table->string('encabezado')->nullable();
            $table->boolean('mostrar_qr')->default(true);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['colegio_id', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantillas_carnet');
    }
};
