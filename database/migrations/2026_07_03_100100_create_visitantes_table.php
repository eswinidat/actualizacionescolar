<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colegio_id')->constrained('schools')->cascadeOnDelete();
            $table->string('tipo_documento', 20)->default('DNI');
            $table->string('numero_documento', 20);
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable();
            $table->string('nombres');
            $table->string('correo')->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('foto')->nullable();
            $table->string('motivo')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['colegio_id', 'numero_documento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitantes');
    }
};
