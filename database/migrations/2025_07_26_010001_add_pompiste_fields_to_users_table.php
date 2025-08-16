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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('type_utilisateur', ['admin', 'gerant', 'pompiste'])->default('gerant')->after('actif');
            $table->uuid('equipe_id')->nullable()->after('type_utilisateur');
            $table->foreign('equipe_id')->references('id')->on('equipes')->nullOnDelete();
            $table->string('numero_pompiste')->nullable()->after('equipe_id')->comment('Numéro d\'identification du pompiste');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['equipe_id']);
            $table->dropColumn(['type_utilisateur', 'equipe_id', 'numero_pompiste']);
        });
    }
};
