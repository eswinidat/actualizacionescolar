<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->enum('tipo_gestion', ['estatal', 'privado'])->default('privado')->after('name');
            $table->string('foto')->nullable()->after('logo');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['tipo_gestion', 'foto']);
        });
    }
};
