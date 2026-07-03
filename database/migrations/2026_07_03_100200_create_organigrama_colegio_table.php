<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organigrama_colegio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colegio_id')->constrained('schools')->cascadeOnDelete();
            $table->string('cargo');
            $table->string('nombre_completo');
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('padre_id')->nullable()->constrained('organigrama_colegio')->nullOnDelete();
            $table->unsignedSmallInteger('orden')->default(0);
            $table->unsignedTinyInteger('nivel')->default(1);
            $table->string('correo')->nullable();
            $table->string('telefono', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organigrama_colegio');
    }
};
