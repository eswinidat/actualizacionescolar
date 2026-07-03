<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carnets_identificacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colegio_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('plantilla_carnet_id')->nullable()->constrained('plantillas_carnet')->nullOnDelete();
            $table->string('tipo_persona', 30);
            $table->string('persona_tipo', 100);
            $table->unsignedBigInteger('persona_id');
            $table->string('numero_documento', 20);
            $table->string('nombres_completos');
            $table->string('correo')->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('foto_ruta')->nullable();
            $table->string('cargo')->nullable();
            $table->string('codigo_carnet', 40);
            $table->timestamp('generado_en');
            $table->timestamps();

            $table->index(['colegio_id', 'tipo_persona']);
            $table->index(['persona_tipo', 'persona_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carnets_identificacion');
    }
};
