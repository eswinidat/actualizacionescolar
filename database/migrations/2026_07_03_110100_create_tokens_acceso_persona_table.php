<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tokens_acceso_persona', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colegio_id')->constrained('schools')->cascadeOnDelete();
            $table->string('tipo_persona', 30);
            $table->string('persona_tipo', 100);
            $table->unsignedBigInteger('persona_id');
            $table->string('token', 64)->unique();
            $table->timestamps();

            $table->unique(['persona_tipo', 'persona_id'], 'tokens_acceso_persona_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tokens_acceso_persona');
    }
};
