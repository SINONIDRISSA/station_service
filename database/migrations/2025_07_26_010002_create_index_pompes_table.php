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
        Schema::create('index_pompes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pompe_id');
            $table->foreign('pompe_id')->references('id')->on('pompes')->cascadeOnDelete();
            $table->uuid('cuve_id')->nullable()->index();
            $table->foreign('cuve_id')->references('id')->on('cuves')->nullOnDelete();
            $table->uuid('pompiste_id');
            $table->foreign('pompiste_id')->references('id')->on('users')->cascadeOnDelete();
            $table->uuid('equipe_id');
            $table->foreign('equipe_id')->references('id')->on('equipes')->cascadeOnDelete();
            $table->date('date_service');
            $table->time('heure_debut');
            $table->time('heure_fin')->nullable();
            $table->decimal('index_debut', 10, 3)->comment('Index de départ de la pompe');
            $table->decimal('index_fin', 10, 3)->nullable()->comment('Index de fin de la pompe');
            $table->decimal('litres_vendus', 10, 3)->nullable()->comment('Litres vendus calculés');
            $table->decimal('recette_theorique', 15, 2)->nullable()->comment('Recette théorique calculée');
            $table->decimal('recette_remise', 15, 2)->nullable()->comment('Recette réellement remise');
            $table->decimal('ecart_recette', 15, 2)->nullable()->comment('Écart entre théorique et remis');
            $table->enum('statut', ['en_cours', 'termine', 'suspendu'])->default('en_cours');
            $table->text('observations')->nullable();
            $table->timestamps();

            // Index pour optimiser les requêtes
            $table->index(['pompe_id', 'date_service']);
            $table->index(['cuve_id', 'date_service']);
            $table->index(['pompiste_id', 'date_service']);
            $table->index(['equipe_id', 'date_service']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('index_pompes');
    }
};
